<?php

namespace Database\Seeders;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;

class LocalSellerDashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() && ! app()->runningUnitTests()) {
            $this->command?->warn('LocalSellerDashboardDemoSeeder hanya boleh dijalankan di environment local/testing.');

            return;
        }

        $seller = User::where('email', 'sari@umkm.test')->first();
        $buyer = User::where('email', 'pembeli@desa.test')->first();
        $shop = $seller ? Shop::where('user_id', $seller->id)->first() : null;

        if (! $shop || ! $buyer) {
            $this->command?->warn('Jalankan DemoDataSeeder terlebih dahulu.');

            return;
        }

        $products = $shop->products()->orderBy('id')->get();
        if ($products->count() < 4) {
            return;
        }

        // Set 2 produk menjadi stok menipis untuk menguji widget Stok Menipis
        $products[2]->update(['stock' => 3]);
        $products[3]->update(['stock' => 0]);

        $scenarios = [
            [
                'number' => 'KPD-LOCAL-001',
                'recipient' => 'Rina Pembeli',
                'status' => OrderStatus::Selesai,
                'delivery' => DeliveryType::Pickup,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::QrisDynamic,
                'days_ago' => 24,
                'items' => [[0, 3], [1, 2]],
            ],
            [
                'number' => 'KPD-LOCAL-002',
                'recipient' => 'Budi Santoso',
                'status' => OrderStatus::Selesai,
                'delivery' => DeliveryType::VillageCourier,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::Cash,
                'days_ago' => 17,
                'items' => [[2, 2], [0, 2]],
            ],
            [
                'number' => 'KPD-LOCAL-003',
                'recipient' => 'Siti Aminah',
                'status' => OrderStatus::Selesai,
                'delivery' => DeliveryType::Expedition,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::QrisStatic,
                'days_ago' => 10,
                'items' => [[3, 2], [1, 4]],
            ],
            [
                'number' => 'KPD-LOCAL-004',
                'recipient' => 'Agus Pratama',
                'status' => OrderStatus::Selesai,
                'delivery' => DeliveryType::Pickup,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::QrisDynamic,
                'days_ago' => 4,
                'items' => [[0, 5], [2, 1]],
            ],
            [
                'number' => 'KPD-LOCAL-005',
                'recipient' => 'Dewi Lestari',
                'status' => OrderStatus::Produksi,
                'delivery' => DeliveryType::Pickup,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::QrisDynamic,
                'days_ago' => 2,
                'mto' => true,
                'estimated_ready_at' => now()->addDay(),
                'items' => [[2, 2]],
            ],
            [
                'number' => 'KPD-LOCAL-006',
                'recipient' => 'Hendra Gunawan',
                'status' => OrderStatus::SiapDiambil,
                'delivery' => DeliveryType::Pickup,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::Cash,
                'days_ago' => 1,
                'pickup_code' => 'AMB-77421',
                'items' => [[0, 2], [1, 3]],
            ],
            [
                'number' => 'KPD-LOCAL-007',
                'recipient' => 'Nadia Putri',
                'status' => OrderStatus::Diproses,
                'delivery' => DeliveryType::VillageCourier,
                'payment_status' => PaymentStatus::Lunas,
                'method' => PaymentMethodType::QrisStatic,
                'days_ago' => 0,
                'items' => [[1, 4], [0, 2]],
            ],
        ];

        foreach ($scenarios as $s) {
            if (Order::where('order_number', $s['number'])->exists()) {
                continue;
            }

            $createdAt = now()->subDays($s['days_ago']);
            $subtotal = 0;
            foreach ($s['items'] as [$idx, $qty]) {
                $subtotal += $products[$idx]->price * $qty;
            }
            $shipping = $s['delivery'] === DeliveryType::Pickup ? 0 : ($s['delivery'] === DeliveryType::VillageCourier ? 5000 : 15000);
            $total = $subtotal + $shipping;

            $order = Order::create([
                'order_number' => $s['number'],
                'user_id' => $buyer->id,
                'shop_id' => $shop->id,
                'status' => $s['status'],
                'delivery_type' => $s['delivery'],
                'pickup_code' => $s['pickup_code'] ?? null,
                'recipient_name' => $s['recipient'],
                'recipient_phone' => '081200001234',
                'shipping_address' => 'Desa Sukamaju RT 02 / RW 01',
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total_amount' => $total,
                'has_mto_items' => $s['mto'] ?? false,
                'estimated_ready_at' => $s['estimated_ready_at'] ?? null,
                'completed_at' => $s['status'] === OrderStatus::Selesai ? $createdAt->copy()->addHours(4) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            foreach ($s['items'] as [$idx, $qty]) {
                $prod = $products[$idx];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $prod->id,
                    'product_name' => $prod->name,
                    'price' => $prod->price,
                    'quantity' => $qty,
                    'subtotal' => $prod->price * $qty,
                    'is_made_to_order' => $prod->is_made_to_order,
                    'production_days' => $prod->production_days,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $s['method'],
                'status' => $s['payment_status'],
                'amount' => $total,
                'paid_amount' => $s['payment_status'] === PaymentStatus::Lunas ? $total : null,
                'paid_at' => $s['payment_status'] === PaymentStatus::Lunas ? $createdAt->copy()->addMinutes(15) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
