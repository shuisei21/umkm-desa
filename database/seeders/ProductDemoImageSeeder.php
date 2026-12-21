<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductDemoImageSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'Keripik Pisang Kepok Manis 250g' => 'images/products/keripik-pisang.webp',
            'Keripik Singkong Balado Daun Jeruk' => 'images/products/keripik-singkong.webp',
            'Kue Nastar Nanas Desa (Toples 500g)' => 'images/products/kue-nastar.webp',
            'Paket Hantaran Camilan Desa (Isi 4)' => 'images/products/paket-hantaran.webp',
            'Keranjang Hantaran Bambu Anyam' => 'images/products/keranjang-bambu.webp',
            'Tampah Bambu Halus Diameter 40cm' => 'images/products/tampah-bambu.webp',
            'Kap Lampu Gantung Bambu Natural' => 'images/products/kap-lampu-bambu.webp',
            'Besek Bambu Ramah Lingkungan (Isi 10)' => 'images/products/besek-bambu.webp',
            'Madu Hutan Randu Murni 500ml' => 'images/products/madu-hutan.webp',
            'Kopi Robusta Sangrai Lereng Desa 250g' => 'images/products/kopi-robusta.webp',
            'Wedang Uwuh Rempah Lengkap (Isi 10)' => 'images/products/wedang-uwuh.webp',
            'Beras Merah Organik Desa 2kg' => 'images/products/beras-merah.webp',
        ];

        foreach ($map as $productName => $imagePath) {
            $product = Product::where('name', $productName)->first();
            if (! $product) {
                continue;
            }

            if (! $product->images()->exists()) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $imagePath,
                    'is_primary' => true,
                    'sort_order' => 1,
                ]);
            }
        }
    }
}
