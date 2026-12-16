<?php

namespace Tests\Feature;

use App\Enums\SeasonalStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\SeasonalCollectionProduct;
use App\Models\Shop;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonalCollectionVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_only_active_seasonal_collections_within_date_range_are_visible_with_approved_products(): void
    {
        $seller = User::factory()->create();
        $shop = Shop::create([
            'user_id' => $seller->id,
            'name' => 'Dapur Panen Desa',
            'village_name' => 'Desa Subur',
            'whatsapp_number' => '08123450001',
            'is_verified' => true,
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Makanan']);

        $approvedProduct = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Kue Lebaran Disetujui',
            'price' => 55000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $pendingProduct = Product::create([
            'shop_id' => $shop->id,
            'category_id' => $category->id,
            'name' => 'Kue Menunggu Persetujuan',
            'price' => 45000,
            'stock' => 20,
            'is_active' => true,
        ]);

        $activeCollection = SeasonalCollection::create([
            'name' => 'Panen Raya & Ramadhan Desa',
            'description' => 'Produk spesial musim panen.',
            'starts_at' => now()->subDays(2),
            'ends_at' => now()->addDays(5),
            'status' => SeasonalStatus::Active,
            'is_global' => true,
        ]);

        $futureCollection = SeasonalCollection::create([
            'name' => 'Promo Tahun Depan',
            'starts_at' => now()->addDays(10),
            'ends_at' => now()->addDays(20),
            'status' => SeasonalStatus::Active,
            'is_global' => true,
        ]);

        $expiredCollection = SeasonalCollection::create([
            'name' => 'Promo Sudah Lewat',
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'status' => SeasonalStatus::Active,
            'is_global' => true,
        ]);

        $draftCollection = SeasonalCollection::create([
            'name' => 'Etalase Masih Draft',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(3),
            'status' => SeasonalStatus::Draft,
            'is_global' => true,
        ]);

        SeasonalCollectionProduct::create([
            'seasonal_collection_id' => $activeCollection->id,
            'product_id' => $approvedProduct->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
        ]);

        SeasonalCollectionProduct::create([
            'seasonal_collection_id' => $activeCollection->id,
            'product_id' => $pendingProduct->id,
            'approval_status' => 'pending',
        ]);

        // Query scope hanya mengembalikan etalase aktif yang sedang dalam periode
        $activeIds = SeasonalCollection::currentlyActive()->pluck('id')->all();
        $this->assertSame([$activeCollection->id], $activeIds);

        // Beranda hanya menampilkan etalase aktif
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Panen Raya &amp; Ramadhan Desa', false);
        $home->assertDontSee('Promo Tahun Depan');
        $home->assertDontSee('Promo Sudah Lewat');
        $home->assertDontSee('Etalase Masih Draft');

        // Halaman khusus etalase aktif hanya menampilkan produk yang disetujui
        $detail = $this->get('/etalase/'.$activeCollection->slug);
        $detail->assertOk();
        $detail->assertSee('Kue Lebaran Disetujui');
        $detail->assertDontSee('Kue Menunggu Persetujuan');

        // Etalase yang belum mulai / sudah lewat / draft mengembalikan 404
        $this->get('/etalase/'.$futureCollection->slug)->assertNotFound();
        $this->get('/etalase/'.$expiredCollection->slug)->assertNotFound();
        $this->get('/etalase/'.$draftCollection->slug)->assertNotFound();
    }
}
