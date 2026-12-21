<?php

namespace Database\Seeders;

use App\Enums\DeliveryType;
use App\Enums\PaymentMethodType;
use App\Enums\SeasonalStatus;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\DeliveryMethod;
use App\Models\DeliveryZone;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\SeasonalCollectionProduct;
use App\Models\Shop;
use App\Models\ShopPaymentMethod;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Desa
        $admin = User::firstOrCreate(
            ['email' => 'admin@desa.test'],
            [
                'name' => 'Admin Desa Sukamaju',
                'phone' => '081100001111',
                'address' => 'Balai Desa Sukamaju',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        // 2. Pembeli Demo
        $buyer = User::firstOrCreate(
            ['email' => 'pembeli@desa.test'],
            [
                'name' => 'Rina Pembeli',
                'phone' => '081200002222',
                'address' => 'Dusun Krajan RT 02 / RW 01, Desa Sukamaju',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $buyer->syncRoles(['pembeli']);

        // 3. 1 Akun Terkunci untuk Demo Lockout 3x Gagal Login
        $lockedUser = User::firstOrCreate(
            ['email' => 'terkunci@desa.test'],
            [
                'name' => 'Budi Akun Terkunci',
                'phone' => '081200009999',
                'address' => 'Dusun Selatan, Desa Sukamaju',
                'password' => Hash::make('password'),
                'failed_login_count' => 3,
                'is_locked' => true,
                'locked_at' => now()->subHours(2),
                'email_verified_at' => now(),
            ]
        );
        $lockedUser->syncRoles(['pembeli']);

        AuditLog::firstOrCreate(
            ['user_id' => $lockedUser->id, 'event' => 'account_locked'],
            [
                'ip_address' => '127.0.0.1',
                'user_agent' => 'DemoSeeder',
                'metadata' => ['reason' => 'max_failed_attempts_reached', 'failed_login_count' => 3],
                'created_at' => now()->subHours(2),
            ]
        );

        // 4. Kategori Produk
        $categories = collect([
            ['name' => 'Makanan Olahan', 'sort_order' => 1, 'description' => 'Camilan, kue tradisional, dan kuliner rumahan warga desa.'],
            ['name' => 'Kerajinan Tangan', 'sort_order' => 2, 'description' => 'Anyaman bambu, tenun, dan kriya buatan pengrajin lokal.'],
            ['name' => 'Hasil Pertanian', 'sort_order' => 3, 'description' => 'Beras organik, rempah, kopi, dan madu asli lereng desa.'],
            ['name' => 'Minuman Herbal', 'sort_order' => 4, 'description' => 'Jamu tradisional, wedang uwuh, dan sirup rempah alami.'],
            ['name' => 'Oleh-Oleh Desa', 'sort_order' => 5, 'description' => 'Paket hantaran khas desa untuk keluarga dan tamu.'],
        ])->mapWithKeys(function ($data) {
            $cat = Category::firstOrCreate(['name' => $data['name']], $data);

            return [$data['name'] => $cat];
        });

        // 5. 3 Toko UMKM + 12 Produk
        $shopsSpec = [
            [
                'seller_email' => 'sari@umkm.test',
                'seller_name' => 'Ibu Sari Rahayu',
                'name' => 'Dapur Keripik Bu Sari',
                'village_name' => 'Desa Sukamaju',
                'whatsapp' => '081234567001',
                'story' => 'Berdiri sejak 2018, Dapur Keripik Bu Sari mengolah pisang kepok, singkong, dan ubi hasil kebun tetangga menjadi camilan renyah tanpa pengawet.',
                'pickup_address' => 'Jl. Melati No. 12, Dusun Krajan, Desa Sukamaju',
                'opening_hours' => 'Senin - Sabtu, 08:00 - 17:00 WIB',
                'products' => [
                    ['name' => 'Keripik Pisang Kepok Manis 250g', 'cat' => 'Makanan Olahan', 'price' => 18000, 'stock' => 40, 'unit' => 'bungkus', 'mto' => false, 'days' => null, 'featured' => true],
                    ['name' => 'Keripik Singkong Balado Daun Jeruk', 'cat' => 'Makanan Olahan', 'price' => 15000, 'stock' => 35, 'unit' => 'bungkus', 'mto' => false, 'days' => null, 'featured' => true],
                    ['name' => 'Kue Nastar Nanas Desa (Toples 500g)', 'cat' => 'Oleh-Oleh Desa', 'price' => 65000, 'stock' => 15, 'unit' => 'toples', 'mto' => true, 'days' => 3, 'featured' => true],
                    ['name' => 'Paket Hantaran Camilan Desa (Isi 4)', 'cat' => 'Oleh-Oleh Desa', 'price' => 72000, 'stock' => 12, 'unit' => 'paket', 'mto' => true, 'days' => 2, 'featured' => false],
                ],
            ],
            [
                'seller_email' => 'hendra@umkm.test',
                'seller_name' => 'Pak Hendra Wijaya',
                'name' => 'Anyaman Bambu Pak Hendra',
                'village_name' => 'Desa Mekarsari',
                'whatsapp' => '081234567002',
                'story' => 'Kelompok pengrajin bambu Desa Mekarsari yang melestarikan anyaman tradisional menjadi perlengkapan rumah tangga estetis dan tahan lama.',
                'pickup_address' => 'Sanggar Bambu RT 04, Desa Mekarsari',
                'opening_hours' => 'Senin - Minggu, 09:00 - 16:00 WIB',
                'products' => [
                    ['name' => 'Keranjang Hantaran Bambu Anyam', 'cat' => 'Kerajinan Tangan', 'price' => 45000, 'stock' => 20, 'unit' => 'pcs', 'mto' => true, 'days' => 4, 'featured' => true],
                    ['name' => 'Tampah Bambu Halus Diameter 40cm', 'cat' => 'Kerajinan Tangan', 'price' => 38000, 'stock' => 25, 'unit' => 'pcs', 'mto' => false, 'days' => null, 'featured' => false],
                    ['name' => 'Kap Lampu Gantung Bambu Natural', 'cat' => 'Kerajinan Tangan', 'price' => 115000, 'stock' => 8, 'unit' => 'pcs', 'mto' => true, 'days' => 5, 'featured' => true],
                    ['name' => 'Besek Bambu Ramah Lingkungan (Isi 10)', 'cat' => 'Kerajinan Tangan', 'price' => 32000, 'stock' => 50, 'unit' => 'ikat', 'mto' => false, 'days' => null, 'featured' => false],
                ],
            ],
            [
                'seller_email' => 'asri@umkm.test',
                'seller_name' => 'Kelompok Tani Lereng Asri',
                'name' => 'Kebun & Madu Lereng Asri',
                'village_name' => 'Desa Sumberrejo',
                'whatsapp' => '081234567003',
                'story' => 'Gabungan petani kopi, madu hutan, dan herbal Desa Sumberrejo yang memanen hasil bumi secara alami dan berkelanjutan.',
                'pickup_address' => 'Rumah Tani Lereng Asri, Desa Sumberrejo',
                'opening_hours' => 'Setiap Hari, 07:30 - 17:00 WIB',
                'products' => [
                    ['name' => 'Madu Hutan Randu Murni 500ml', 'cat' => 'Hasil Pertanian', 'price' => 85000, 'stock' => 30, 'unit' => 'botol', 'mto' => false, 'days' => null, 'featured' => true],
                    ['name' => 'Kopi Robusta Sangrai Lereng Desa 250g', 'cat' => 'Hasil Pertanian', 'price' => 42000, 'stock' => 28, 'unit' => 'bungkus', 'mto' => false, 'days' => null, 'featured' => true],
                    ['name' => 'Wedang Uwuh Rempah Lengkap (Isi 10)', 'cat' => 'Minuman Herbal', 'price' => 28000, 'stock' => 45, 'unit' => 'pak', 'mto' => false, 'days' => null, 'featured' => true],
                    ['name' => 'Beras Merah Organik Desa 2kg', 'cat' => 'Hasil Pertanian', 'price' => 48000, 'stock' => 22, 'unit' => 'kantong', 'mto' => false, 'days' => null, 'featured' => false],
                ],
            ],
        ];

        $allProducts = collect();

        foreach ($shopsSpec as $spec) {
            $seller = User::firstOrCreate(
                ['email' => $spec['seller_email']],
                [
                    'name' => $spec['seller_name'],
                    'phone' => $spec['whatsapp'],
                    'address' => $spec['pickup_address'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $seller->syncRoles(['penjual']);

            $shop = Shop::firstOrCreate(
                ['user_id' => $seller->id],
                [
                    'name' => $spec['name'],
                    'village_name' => $spec['village_name'],
                    'story' => $spec['story'],
                    'address' => $spec['pickup_address'],
                    'pickup_address' => $spec['pickup_address'],
                    'opening_hours' => $spec['opening_hours'],
                    'whatsapp_number' => $spec['whatsapp'],
                    'is_verified' => true,
                    'verified_at' => now(),
                    'is_active' => true,
                ]
            );

            // Metode Pengantaran
            DeliveryMethod::updateOrCreate(['shop_id' => $shop->id, 'type' => DeliveryType::Pickup->value], ['is_enabled' => true]);
            DeliveryMethod::updateOrCreate(['shop_id' => $shop->id, 'type' => DeliveryType::VillageCourier->value], ['is_enabled' => true]);
            DeliveryMethod::updateOrCreate(['shop_id' => $shop->id, 'type' => DeliveryType::Expedition->value], ['is_enabled' => true, 'flat_rate' => 15000]);

            // Zona Kurir Desa
            DeliveryZone::firstOrCreate(['shop_id' => $shop->id, 'zone_name' => 'Dalam Desa ('.$spec['village_name'].')'], ['fee' => 5000, 'estimated_time' => '30 - 60 menit', 'is_active' => true]);
            DeliveryZone::firstOrCreate(['shop_id' => $shop->id, 'zone_name' => 'Desa Tetangga / Kecamatan'], ['fee' => 10000, 'estimated_time' => '1 - 2 jam', 'is_active' => true]);

            // Slot Pengambilan
            PickupSlot::firstOrCreate(['shop_id' => $shop->id, 'day_label' => 'Pagi (Senin - Sabtu)'], ['start_time' => '09:00', 'end_time' => '12:00', 'is_active' => true]);
            PickupSlot::firstOrCreate(['shop_id' => $shop->id, 'day_label' => 'Sore (Senin - Sabtu)'], ['start_time' => '14:00', 'end_time' => '17:00', 'is_active' => true]);

            // Metode Pembayaran
            ShopPaymentMethod::updateOrCreate(['shop_id' => $shop->id, 'method' => PaymentMethodType::Cash->value], ['is_enabled' => true]);
            ShopPaymentMethod::updateOrCreate(['shop_id' => $shop->id, 'method' => PaymentMethodType::QrisStatic->value], ['is_enabled' => true, 'account_label' => $shop->name]);
            ShopPaymentMethod::updateOrCreate(['shop_id' => $shop->id, 'method' => PaymentMethodType::QrisDynamic->value], ['is_enabled' => true]);

            foreach ($spec['products'] as $p) {
                $product = Product::firstOrCreate(
                    ['shop_id' => $shop->id, 'name' => $p['name']],
                    [
                        'category_id' => $categories[$p['cat']]->id,
                        'description' => "Produk asli {$shop->name} dari {$shop->village_name}. Diolah dari bahan pilihan berkualitas tinggi khas pedesaan.",
                        'price' => $p['price'],
                        'stock' => $p['stock'],
                        'weight_grams' => 500,
                        'unit' => $p['unit'],
                        'is_made_to_order' => $p['mto'],
                        'production_days' => $p['days'],
                        'is_featured' => $p['featured'],
                        'is_active' => true,
                    ]
                );
                $allProducts->push($product);
            }
        }

        // 6. 1 Etalase Musiman Aktif
        $seasonal = SeasonalCollection::firstOrCreate(
            ['slug' => 'panen-raya-oleh-oleh-desa'],
            [
                'name' => 'Panen Raya & Oleh-Oleh Khas Desa',
                'description' => 'Rayakan musim panen desa bersama pilihan produk segar, kue buatan pesanan, dan kerajinan bambu langsung dari warga.',
                'starts_at' => now()->subDays(2),
                'ends_at' => now()->addDays(14),
                'status' => SeasonalStatus::Active,
                'is_global' => true,
                'created_by' => $admin->id,
            ]
        );

        foreach ($allProducts->take(5) as $idx => $prod) {
            SeasonalCollectionProduct::firstOrCreate(
                ['seasonal_collection_id' => $seasonal->id, 'product_id' => $prod->id],
                [
                    'approval_status' => $idx < 4 ? 'approved' : 'pending',
                    'approved_by' => $idx < 4 ? $admin->id : null,
                    'approved_at' => $idx < 4 ? now() : null,
                ]
            );
        }

        $this->call(ProductDemoImageSeeder::class);
    }
}
