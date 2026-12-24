<?php

namespace Tests\Feature;

use App\Livewire\HomePage;
use App\Livewire\ProductDetail;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PurchaseRequiresLoginTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private Shop $shop;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);

        $seller = User::factory()->create();
        $seller->assignRole('penjual');

        $this->shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Toko Uji Desa',
            'village_name' => 'Desa Sukamaju',
            'whatsapp_number' => '081234567890',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Makanan Olahan',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'shop_id' => $this->shop->id,
            'category_id' => $category->id,
            'name' => 'Keripik Pisang Uji',
            'price' => 20000,
            'stock' => 10,
            'unit' => 'bungkus',
            'is_active' => true,
        ]);
    }

    public function test_guest_cannot_access_cart_or_checkout_without_login(): void
    {
        $this->get(route('cart'))->assertRedirect(route('login'));
        $this->get(route('checkout.show', $this->shop))->assertRedirect(route('login'));
    }

    public function test_guest_add_to_cart_from_home_redirects_to_login(): void
    {
        Livewire::test(HomePage::class)
            ->call('addToCart', $this->product->id)
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_add_to_cart_from_product_detail_redirects_to_login(): void
    {
        Livewire::test(ProductDetail::class, ['slug' => $this->product->slug])
            ->call('addToCart')
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_logged_in_buyer_can_add_to_cart(): void
    {
        $buyer = User::factory()->create();
        $buyer->assignRole('pembeli');

        $this->actingAs($buyer);

        Livewire::test(ProductDetail::class, ['slug' => $this->product->slug])
            ->call('addToCart')
            ->assertRedirect(route('cart'));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);
    }
}
