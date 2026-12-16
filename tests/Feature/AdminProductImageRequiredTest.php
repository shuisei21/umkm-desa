<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\ProductResource\Pages\CreateProduct as AdminCreateProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminProductImageRequiredTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
    }

    public function test_admin_cannot_create_product_without_image(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $seller = User::factory()->create();
        $seller->assignRole('penjual');

        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Toko Uji Desa',
            'village_name' => 'Desa Uji',
            'whatsapp_number' => '08123456789',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Makanan Olahan']);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(AdminCreateProduct::class)
            ->fillForm([
                'shop_id' => $shop->id,
                'category_id' => $category->id,
                'name' => 'Keripik Tanpa Foto',
                'price' => 20000,
                'stock' => 10,
                'unit' => 'bungkus',
                'weight_grams' => 250,
                'images' => [],
            ])
            ->call('create')
            ->assertHasFormErrors(['images']);

        $this->assertDatabaseMissing('products', [
            'name' => 'Keripik Tanpa Foto',
        ]);
    }

    public function test_admin_can_create_product_with_image_and_it_is_compressed_and_saved(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $seller = User::factory()->create();
        $seller->assignRole('penjual');

        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Toko Uji Desa',
            'village_name' => 'Desa Uji',
            'whatsapp_number' => '08123456789',
            'is_verified' => true,
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Makanan Olahan']);

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $fakePhoto = UploadedFile::fake()->image('keripik-pisang.jpg', 800, 600);

        Livewire::test(AdminCreateProduct::class)
            ->fillForm([
                'shop_id' => $shop->id,
                'category_id' => $category->id,
                'name' => 'Keripik Pisang Dengan Foto',
                'price' => 22000,
                'stock' => 15,
                'unit' => 'bungkus',
                'weight_grams' => 300,
                'images' => [
                    [
                        'path' => [$fakePhoto],
                        'is_primary' => true,
                    ],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $product = Product::where('name', 'Keripik Pisang Dengan Foto')->with('images')->first();
        $this->assertNotNull($product);
        $this->assertCount(1, $product->images);
        $this->assertTrue($product->images->first()->is_primary);
        $this->assertStringEndsWith('.webp', $product->images->first()->path);
        Storage::disk('public')->assertExists($product->images->first()->path);
    }
}
