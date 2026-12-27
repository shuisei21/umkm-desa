<?php

namespace Tests\Feature;

use App\Actions\Order\ConfirmPaymentAction;
use App\Actions\Order\CreateOrderAction;
use App\Actions\Order\VerifyPickupCodeAction;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Enums\SeasonalStatus;
use App\Filament\Seller\Pages\SeasonalSubmissions;
use App\Filament\Seller\Pages\ShopSettings;
use App\Livewire\CheckoutPage;
use App\Livewire\OrderDetail;
use App\Models\Cart;
use App\Models\Category;
use App\Models\DeliveryMethod;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\SeasonalCollectionProduct;
use App\Models\Shop;
use App\Models\ShopPaymentMethod;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class OrderIntegrityTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;

    private User $buyer;

    private Shop $shop;

    private Category $category;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        config()->set('marketplace.payment.midtrans.server_key', 'SB-Mid-server-test-secret');

        $this->seller = User::factory()->create();
        $this->seller->assignRole('penjual');

        $this->buyer = User::factory()->create();
        $this->buyer->assignRole('pembeli');

        $this->shop = Shop::create([
            'user_id' => $this->seller->id,
            'name' => 'Dapur Uji Integritas',
            'village_name' => 'Desa Sukamaju',
            'whatsapp_number' => '081234567890',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->category = Category::create(['name' => 'Makanan Olahan']);

        $this->product = Product::create([
            'shop_id' => $this->shop->id,
            'category_id' => $this->category->id,
            'name' => 'Keripik Pisang Integritas',
            'price' => 25000,
            'stock' => 10,
            'weight_grams' => 300,
            'unit' => 'bungkus',
            'is_active' => true,
        ]);
    }

    public function test_checkout_rejects_inactive_or_unverified_shop_disabled_methods_inactive_slot_and_past_pickup_date(): void
    {
        $unverifiedShop = Shop::create([
            'user_id' => User::factory()->create()->id,
            'name' => 'Toko Belum Verifikasi',
            'village_name' => 'Desa Baru',
            'whatsapp_number' => '081200000001',
            'is_verified' => false,
            'is_active' => true,
        ]);

        // CheckoutPage::mount() returns 404 for unverified shop
        $this->actingAs($this->buyer)
            ->get(route('checkout.show', $unverifiedShop))
            ->assertNotFound();

        // CreateOrderAction rejects unverified shop
        try {
            app(CreateOrderAction::class)->execute($this->buyer, $unverifiedShop, [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ], ['delivery_type' => 'pickup', 'payment_method' => 'cash']);
            $this->fail('Seharusnya ditolak karena toko belum terverifikasi.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('shop', $e->errors());
        }

        // Configure shop with only pickup + cash enabled
        DeliveryMethod::create(['shop_id' => $this->shop->id, 'type' => DeliveryType::Pickup->value, 'is_enabled' => true]);
        DeliveryMethod::create(['shop_id' => $this->shop->id, 'type' => DeliveryType::Expedition->value, 'is_enabled' => false]);
        ShopPaymentMethod::create(['shop_id' => $this->shop->id, 'method' => PaymentMethodType::Cash->value, 'is_enabled' => true]);
        ShopPaymentMethod::create(['shop_id' => $this->shop->id, 'method' => PaymentMethodType::QrisStatic->value, 'is_enabled' => false]);

        // Disabled delivery method rejected
        try {
            app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ], ['delivery_type' => 'expedition', 'payment_method' => 'qris_static']);
            $this->fail('Seharusnya ditolak karena ekspedisi dimatikan.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('delivery_type', $e->errors());
        }

        // Disabled payment method rejected
        try {
            app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ], ['delivery_type' => 'pickup', 'payment_method' => 'qris_static']);
            $this->fail('Seharusnya ditolak karena QRIS statis dimatikan.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('payment_method', $e->errors());
        }

        // Inactive pickup slot rejected
        $inactiveSlot = PickupSlot::create([
            'shop_id' => $this->shop->id,
            'day_label' => 'Minggu',
            'start_time' => '09:00',
            'end_time' => '12:00',
            'is_active' => false,
        ]);

        try {
            app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
                ['product_id' => $this->product->id, 'quantity' => 1],
            ], [
                'delivery_type' => 'pickup',
                'payment_method' => 'cash',
                'pickup_slot_id' => $inactiveSlot->id,
            ]);
            $this->fail('Seharusnya ditolak karena slot pengambilan nonaktif.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('pickup_slot_id', $e->errors());
        }

        // Past & malformed pickup_date rejected in CreateOrderAction & CheckoutPage
        foreach ([now()->subDay()->toDateString(), 'bukan-tanggal-valid'] as $badDate) {
            try {
                app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
                    ['product_id' => $this->product->id, 'quantity' => 1],
                ], [
                    'delivery_type' => 'pickup',
                    'payment_method' => 'cash',
                    'pickup_date' => $badDate,
                ]);
                $this->fail("Seharusnya ditolak untuk tanggal ambil: {$badDate}");
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('pickup_date', $e->errors());
            }
        }

        $cart = Cart::create(['user_id' => $this->buyer->id]);
        $cart->items()->create([
            'product_id' => $this->product->id,
            'shop_id' => $this->shop->id,
            'quantity' => 1,
        ]);

        $this->actingAs($this->buyer);
        Livewire::test(CheckoutPage::class, ['shop' => $this->shop])
            ->set('recipient_name', 'Pembeli Uji')
            ->set('recipient_phone', '08123456789')
            ->set('delivery_type', 'pickup')
            ->set('payment_method', 'cash')
            ->set('pickup_date', now()->subDay()->toDateString())
            ->call('placeOrder')
            ->assertHasErrors(['pickup_date']);
    }

    public function test_verify_pickup_code_enforces_payment_and_order_status(): void
    {
        $action = app(CreateOrderAction::class);
        $verify = app(VerifyPickupCodeAction::class);

        // 1. Unpaid QRIS order cannot be picked up
        $qrisOrder = $action->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 1],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'qris_static']);

        try {
            $verify->execute($this->shop, $qrisOrder->pickup_code, $this->seller);
            $this->fail('Pickup QRIS belum lunas seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('pickup_code', $e->errors());
        }

        // 2. Cancelled order cannot be picked up
        $qrisOrder->update(['status' => OrderStatus::Dibatalkan]);
        try {
            $verify->execute($this->shop, $qrisOrder->pickup_code, $this->seller);
            $this->fail('Pickup pesanan dibatalkan seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('pickup_code', $e->errors());
        }

        // 3. Cash pickup succeeds and marks payment Lunas + order Selesai
        $cashOrder = $action->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 1],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'cash']);

        $verified = $verify->execute($this->shop, $cashOrder->pickup_code, $this->seller, $cashOrder->total_amount);
        $this->assertSame(OrderStatus::Selesai, $verified->status);
        $this->assertSame(PaymentStatus::Lunas, $verified->payment->refresh()->status);
        $this->assertNotNull($verified->pickup_verified_at);

        // 4. Re-verifying completed order is rejected
        try {
            $verify->execute($this->shop, $cashOrder->pickup_code, $this->seller);
            $this->fail('Pickup pesanan yang sudah selesai seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('pickup_code', $e->errors());
        }

        // 5. Cash order with expired/failed payment cannot be completed
        $expiredCashOrder = $action->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 1],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'cash']);
        $expiredCashOrder->payment->update(['status' => PaymentStatus::Kedaluwarsa]);

        try {
            $verify->execute($this->shop, $expiredCashOrder->pickup_code, $this->seller);
            $this->fail('Pickup dengan pembayaran kedaluwarsa seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('pickup_code', $e->errors());
        }
        $this->assertNotSame(OrderStatus::Selesai, $expiredCashOrder->refresh()->status);
    }

    public function test_order_detail_guards_proof_upload_and_confirm_received(): void
    {
        Storage::fake('public');

        $order = app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 1],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'qris_static']);

        $this->actingAs($this->buyer);

        // Confirm received while unpaid must be blocked with error
        $order->update(['status' => OrderStatus::SiapDiambil]);
        Livewire::test(OrderDetail::class, ['orderNumber' => $order->order_number])
            ->call('confirmReceived')
            ->assertHasErrors(['order']);

        $this->assertSame(OrderStatus::SiapDiambil, $order->refresh()->status);

        // Upload proof on cancelled order must be blocked with error
        $cancelledOrder = app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 1],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'qris_static']);
        $cancelledOrder->update(['status' => OrderStatus::Dibatalkan]);

        Livewire::test(OrderDetail::class, ['orderNumber' => $cancelledOrder->order_number])
            ->set('proofFile', UploadedFile::fake()->image('cancelled.jpg', 400, 400))
            ->call('uploadPaymentProof')
            ->assertHasErrors(['order']);

        $this->assertSame(PaymentStatus::Menunggu, $cancelledOrder->payment->refresh()->status);

        // Once paid Lunas, uploadPaymentProof must NOT downgrade payment back to MenungguKonfirmasi
        app(ConfirmPaymentAction::class)->execute($order->payment, $this->seller);
        $this->assertSame(PaymentStatus::Lunas, $order->payment->refresh()->status);

        Livewire::test(OrderDetail::class, ['orderNumber' => $order->order_number])
            ->set('proofFile', UploadedFile::fake()->image('proof.jpg', 400, 400))
            ->call('uploadPaymentProof')
            ->assertHasErrors(['order']);

        $this->assertSame(PaymentStatus::Lunas, $order->payment->refresh()->status);

        // Now confirmReceived succeeds because payment is Lunas
        Livewire::test(OrderDetail::class, ['orderNumber' => $order->order_number])
            ->call('confirmReceived');

        $this->assertSame(OrderStatus::Selesai, $order->refresh()->status);
    }

    public function test_confirm_payment_rejects_expired_cancelled_orders_and_webhook_expiry_never_double_restocks(): void
    {
        $order = app(CreateOrderAction::class)->execute($this->buyer, $this->shop, [
            ['product_id' => $this->product->id, 'quantity' => 3],
        ], ['delivery_type' => 'pickup', 'payment_method' => 'qris_dynamic']);

        $this->assertSame(7, $this->product->refresh()->stock);

        // Expire via scheduler -> restores stock once to 10
        $order->payment->update(['expires_at' => now()->subMinute()]);
        Artisan::call('payments:expire');
        Artisan::call('payments:expire'); // second run must be idempotent

        $this->assertSame(PaymentStatus::Kedaluwarsa, $order->payment->refresh()->status);
        $this->assertSame(OrderStatus::Dibatalkan, $order->refresh()->status);
        $this->assertSame(10, $this->product->refresh()->stock);

        // Late ConfirmPaymentAction must NOT mark expired/cancelled order as Lunas
        app(ConfirmPaymentAction::class)->execute($order->payment, $this->seller);
        $this->assertSame(PaymentStatus::Kedaluwarsa, $order->payment->refresh()->status);
        $this->assertSame(OrderStatus::Dibatalkan, $order->refresh()->status);

        // Duplicate / cross-terminal failed webhook (cancel) must NOT overwrite Kedaluwarsa or double-restock
        $grossAmount = number_format($order->total_amount, 2, '.', '');
        $statusCode = '202';
        $sig = hash('sha512', $order->order_number.$statusCode.$grossAmount.'SB-Mid-server-test-secret');

        $this->postJson('/webhooks/payments/midtrans', [
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'cancel',
            'signature_key' => $sig,
        ])->assertOk();

        $this->assertSame(PaymentStatus::Kedaluwarsa, $order->payment->refresh()->status);
        $this->assertSame(10, $this->product->refresh()->stock);
    }

    public function test_seasonal_submissions_protects_approved_status_and_rejects_inactive_or_archived(): void
    {
        $activeCol = SeasonalCollection::create([
            'name' => 'Promo Panen Aktif',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(7),
            'status' => SeasonalStatus::Active,
            'is_global' => true,
        ]);

        $archivedCol = SeasonalCollection::create([
            'name' => 'Promo Arsip',
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'status' => SeasonalStatus::Archived,
            'is_global' => true,
        ]);

        $inactiveProduct = Product::create([
            'shop_id' => $this->shop->id,
            'category_id' => $this->category->id,
            'name' => 'Produk Nonaktif',
            'price' => 10000,
            'stock' => 5,
            'is_active' => false,
        ]);

        $approved = SeasonalCollectionProduct::create([
            'seasonal_collection_id' => $activeCol->id,
            'product_id' => $this->product->id,
            'approval_status' => 'approved',
        ]);

        $this->actingAs($this->seller);

        // Re-submitting approved product must keep approved status
        Livewire::test(SeasonalSubmissions::class)
            ->set('selectedCollectionId', $activeCol->id)
            ->set('selectedProductId', $this->product->id)
            ->call('submitProduct');

        $this->assertSame('approved', $approved->refresh()->approval_status);

        // Inactive product & archived collection must not create submissions
        Livewire::test(SeasonalSubmissions::class)
            ->set('selectedCollectionId', $activeCol->id)
            ->set('selectedProductId', $inactiveProduct->id)
            ->call('submitProduct');

        Livewire::test(SeasonalSubmissions::class)
            ->set('selectedCollectionId', $archivedCol->id)
            ->set('selectedProductId', $this->product->id)
            ->call('submitProduct');

        $this->assertDatabaseCount('seasonal_collection_products', 1);
    }

    public function test_shop_settings_validates_profile_qris_upload_slots_and_method_combinations(): void
    {
        Storage::fake('public');
        $this->actingAs($this->seller);

        // Empty shop name rejected
        Livewire::test(ShopSettings::class)
            ->set('name', '')
            ->call('saveProfile')
            ->assertHasErrors(['name']);

        // Invalid non-image QRIS file rejected
        Livewire::test(ShopSettings::class)
            ->set('enable_pickup', true)
            ->set('enable_cash', true)
            ->set('qris_upload', UploadedFile::fake()->create('fake.pdf', 100, 'application/pdf'))
            ->call('saveDeliveryAndPayment')
            ->assertHasErrors(['qris_upload']);

        // Incompatible combination (expedition only + cash only) must not persist
        Livewire::test(ShopSettings::class)
            ->set('enable_pickup', false)
            ->set('enable_village_courier', false)
            ->set('enable_expedition', true)
            ->set('enable_cash', true)
            ->set('enable_qris_static', false)
            ->set('enable_qris_dynamic', false)
            ->call('saveDeliveryAndPayment');

        $this->assertDatabaseMissing('delivery_methods', [
            'shop_id' => $this->shop->id,
            'type' => DeliveryType::Expedition->value,
            'is_enabled' => true,
        ]);

        // All delivery methods disabled must not persist
        Livewire::test(ShopSettings::class)
            ->set('enable_pickup', false)
            ->set('enable_village_courier', false)
            ->set('enable_expedition', false)
            ->set('enable_cash', true)
            ->call('saveDeliveryAndPayment');

        $this->assertDatabaseCount('delivery_methods', 0);

        // All payment methods disabled must not persist
        Livewire::test(ShopSettings::class)
            ->set('enable_pickup', true)
            ->set('enable_cash', false)
            ->set('enable_qris_static', false)
            ->set('enable_qris_dynamic', false)
            ->call('saveDeliveryAndPayment');

        $this->assertDatabaseCount('shop_payment_methods', 0);

        // Enabling qris_static without existing or uploaded image must not persist
        Livewire::test(ShopSettings::class)
            ->set('enable_pickup', true)
            ->set('enable_cash', false)
            ->set('enable_qris_static', true)
            ->set('qris_upload', null)
            ->call('saveDeliveryAndPayment');

        $this->assertDatabaseCount('shop_payment_methods', 0);

        // addZone validation rejects empty name and negative fee
        Livewire::test(ShopSettings::class)
            ->set('new_zone_name', '')
            ->set('new_zone_fee', -500)
            ->call('addZone')
            ->assertHasErrors(['new_zone_name', 'new_zone_fee']);

        // Reversed slot time rejected
        Livewire::test(ShopSettings::class)
            ->set('new_slot_day', 'Senin')
            ->set('new_slot_start', '16:00')
            ->set('new_slot_end', '09:00')
            ->call('addSlot')
            ->assertHasErrors(['new_slot_end']);
    }
}
