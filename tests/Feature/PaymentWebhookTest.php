<?php

namespace Tests\Feature;

use App\Actions\Order\CreateOrderAction;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        config()->set('marketplace.payment.midtrans.server_key', 'SB-Mid-server-test-secret');
    }

    public function test_webhook_rejects_invalid_signature_and_processes_valid_webhook_idempotently(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();

        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Kopi Gunung Desa',
            'village_name' => 'Desa Lereng',
            'whatsapp_number' => '08129999000',
            'is_verified' => true,
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Pertanian']);
        $product = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Kopi Robusta 250g',
            'price' => 45000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $order = app(CreateOrderAction::class)->execute($buyer, $shop, [
            ['product_id' => $product->id, 'quantity' => 2],
        ], [
            'delivery_type' => 'pickup',
            'payment_method' => 'qris_dynamic',
        ]);

        $grossAmount = number_format($order->total_amount, 2, '.', '');
        $statusCode = '200';
        $validSignature = hash('sha512', $order->order_number.$statusCode.$grossAmount.'SB-Mid-server-test-secret');

        // 1. Signature salah ditolak HTTP 403
        $invalidRes = $this->postJson('/webhooks/payments/midtrans', [
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ]);
        $invalidRes->assertStatus(403);
        $this->assertSame(PaymentStatus::Menunggu, $order->payment->refresh()->status);

        // 2. Signature valid mengubah status menjadi lunas & pesanan diproses
        $payload = [
            'order_id' => $order->order_number,
            'transaction_id' => 'mid-tx-12345',
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => $validSignature,
        ];

        $validRes = $this->postJson('/webhooks/payments/midtrans', $payload);
        $validRes->assertOk()->assertJson(['status' => 'lunas']);

        $payment = $order->payment->refresh();
        $this->assertSame(PaymentStatus::Lunas, $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame(OrderStatus::Diproses, $order->refresh()->status);

        $firstPaidAt = $payment->paid_at->toIso8601String();

        // 3. Webhook duplikat bersifat idempotent (HTTP 200, tidak mengubah paid_at)
        $replayRes = $this->postJson('/webhooks/payments/midtrans', $payload);
        $replayRes->assertOk()->assertJson(['idempotent' => true]);
        $this->assertSame($firstPaidAt, $payment->refresh()->paid_at->toIso8601String());
    }

    public function test_scheduler_expires_unpaid_payments_and_restores_stock(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Madu Hutan Desa',
            'village_name' => 'Desa Rimba',
            'whatsapp_number' => '08129999111',
            'is_verified' => true,
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Pertanian']);
        $product = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Madu Murni',
            'price' => 80000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = app(CreateOrderAction::class)->execute($buyer, $shop, [
            ['product_id' => $product->id, 'quantity' => 2],
        ], [
            'delivery_type' => 'pickup',
            'payment_method' => 'qris_static',
        ]);

        $this->assertSame(3, $product->refresh()->stock);

        // Simulasikan pembayaran telah melewati batas waktu
        $order->payment->update(['expires_at' => now()->subMinute()]);

        Artisan::call('payments:expire');

        $this->assertSame(PaymentStatus::Kedaluwarsa, $order->payment->refresh()->status);
        $this->assertSame(OrderStatus::Dibatalkan, $order->refresh()->status);
        $this->assertSame(5, $product->refresh()->stock);
    }
}
