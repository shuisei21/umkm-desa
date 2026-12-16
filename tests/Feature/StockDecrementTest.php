<?php

namespace Tests\Feature;

use App\Actions\Order\CreateOrderAction;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockDecrementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_stock_decrements_atomically_and_prevents_two_buyers_ordering_last_stock(): void
    {
        $seller = User::factory()->create();
        $seller->assignRole('penjual');

        $buyer1 = User::factory()->create();
        $buyer1->assignRole('pembeli');

        $buyer2 = User::factory()->create();
        $buyer2->assignRole('pembeli');

        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Dapur Desa Makmur',
            'village_name' => 'Desa Makmur',
            'whatsapp_number' => '08123456789',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Makanan Olahan']);

        $product = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Keripik Pisang Terakhir',
            'price' => 15000,
            'stock' => 1,
            'weight_grams' => 250,
            'unit' => 'bungkus',
            'is_active' => true,
        ]);

        $action = app(CreateOrderAction::class);

        // Pembeli pertama berhasil memesan stok terakhir
        $order1 = $action->execute($buyer1, $shop, [
            ['product_id' => $product->id, 'quantity' => 1],
        ], [
            'delivery_type' => 'pickup',
            'payment_method' => 'cash',
        ]);

        $this->assertNotNull($order1->pickup_code);
        $this->assertSame(0, $product->refresh()->stock);

        // Pembeli kedua mencoba memesan stok yang sama -> harus ditolak & stok tetap 0
        try {
            $action->execute($buyer2, $shop, [
                ['product_id' => $product->id, 'quantity' => 1],
            ], [
                'delivery_type' => 'pickup',
                'payment_method' => 'cash',
            ]);
            $this->fail('Pesanan kedua seharusnya gagal karena stok habis.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('stock', $e->errors());
        }

        $this->assertSame(0, $product->refresh()->stock);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_cash_payment_is_rejected_for_expedition_delivery(): void
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Toko Tenun Desa',
            'village_name' => 'Desa Tenun',
            'whatsapp_number' => '08123456780',
            'is_verified' => true,
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Kerajinan']);
        $product = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Kain Tenun',
            'price' => 120000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->expectException(ValidationException::class);

        app(CreateOrderAction::class)->execute($buyer, $shop, [
            ['product_id' => $product->id, 'quantity' => 1],
        ], [
            'delivery_type' => 'expedition',
            'payment_method' => 'cash',
        ]);
    }
}
