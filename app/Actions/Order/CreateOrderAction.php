<?php

namespace App\Actions\Order;

use App\Contracts\PaymentGateway;
use App\Contracts\ShippingRateProvider;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\DeliveryMethod;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PickupSlot;
use App\Models\Product;
use App\Models\Shop;
use App\Models\ShopPaymentMethod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateOrderAction
{
    public function __construct(
        protected PaymentGateway $paymentGateway,
        protected ShippingRateProvider $shippingRate,
    ) {}

    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $lineItems
     * @param  array<string, mixed>  $options
     *
     * @throws ValidationException
     */
    public function execute(User $buyer, Shop $shop, array $lineItems, array $options): Order
    {
        if (empty($lineItems)) {
            throw ValidationException::withMessages(['items' => 'Keranjang belanja untuk toko ini kosong.']);
        }

        if (! $shop->is_active || ! $shop->is_verified) {
            throw ValidationException::withMessages([
                'shop' => 'Toko ini sedang tidak aktif atau belum terverifikasi.',
            ]);
        }

        $deliveryType = DeliveryType::from((string) ($options['delivery_type'] ?? 'pickup'));
        $paymentMethod = PaymentMethodType::from((string) ($options['payment_method'] ?? 'cash'));

        // Tunai hanya diperbolehkan untuk Ambil di Tempat dan Antar Kurir Desa
        if ($paymentMethod === PaymentMethodType::Cash && ! $deliveryType->supportsCash()) {
            throw ValidationException::withMessages([
                'payment_method' => 'Pembayaran tunai hanya tersedia untuk Ambil di Tempat atau Antar Kurir Desa.',
            ]);
        }

        if ($shop->deliveryMethods()->exists()) {
            $deliveryEnabled = DeliveryMethod::where('shop_id', $shop->id)
                ->where('type', $deliveryType->value)
                ->where('is_enabled', true)
                ->exists();

            if (! $deliveryEnabled) {
                throw ValidationException::withMessages([
                    'delivery_type' => 'Metode pengantaran yang dipilih tidak tersedia di toko ini.',
                ]);
            }
        }

        if ($shop->paymentMethods()->exists()) {
            $paymentEnabled = ShopPaymentMethod::where('shop_id', $shop->id)
                ->where('method', $paymentMethod->value)
                ->where('is_enabled', true)
                ->exists();

            if (! $paymentEnabled) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Metode pembayaran yang dipilih tidak tersedia di toko ini.',
                ]);
            }
        }

        if ($deliveryType === DeliveryType::Pickup && ! empty($options['pickup_date'])) {
            try {
                $parsedDate = Carbon::parse((string) $options['pickup_date'])->startOfDay();
            } catch (\Throwable) {
                throw ValidationException::withMessages([
                    'pickup_date' => 'Format tanggal ambil di tempat tidak valid.',
                ]);
            }

            if ($parsedDate->lt(now()->startOfDay())) {
                throw ValidationException::withMessages([
                    'pickup_date' => 'Tanggal ambil di tempat tidak boleh di masa lalu.',
                ]);
            }
        }

        $order = DB::transaction(function () use ($buyer, $shop, $lineItems, $options, $deliveryType, $paymentMethod) {
            $subtotal = 0;
            $totalWeight = 0;
            $hasMto = false;
            $maxProductionDays = 0;
            $preparedItems = [];

            // Sort product_id untuk mencegah deadlock saat lockForUpdate
            usort($lineItems, fn ($a, $b) => $a['product_id'] <=> $b['product_id']);

            foreach ($lineItems as $item) {
                $qty = max(1, (int) $item['quantity']);

                /** @var Product|null $product */
                $product = Product::where('id', $item['product_id'])
                    ->where('shop_id', $shop->id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak lagi tersedia.',
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $product->decrement('stock', $qty);

                $lineSubtotal = $product->price * $qty;
                $subtotal += $lineSubtotal;
                $totalWeight += $product->weight_grams * $qty;

                if ($product->is_made_to_order) {
                    $hasMto = true;
                    $maxProductionDays = max($maxProductionDays, (int) ($product->production_days ?? 2));
                }

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                    'is_made_to_order' => $product->is_made_to_order,
                    'production_days' => $product->production_days,
                ];
            }

            $shippingCost = 0;
            $deliveryZoneId = null;
            $pickupSlotId = null;
            $pickupDate = null;
            $pickupCode = null;
            $courierName = null;

            if ($deliveryType === DeliveryType::VillageCourier) {
                $zone = DeliveryZone::where('shop_id', $shop->id)
                    ->where('id', $options['delivery_zone_id'] ?? 0)
                    ->where('is_active', true)
                    ->first();

                if (! $zone) {
                    throw ValidationException::withMessages([
                        'delivery_zone_id' => 'Silakan pilih zona antar kurir desa.',
                    ]);
                }

                $deliveryZoneId = $zone->id;
                $shippingCost = $zone->fee;
                $courierName = 'Kurir Desa — '.$zone->zone_name;
            } elseif ($deliveryType === DeliveryType::Expedition) {
                $courierName = (string) ($options['courier_name'] ?? 'Ekspedisi Reguler');
                $shippingCost = $this->shippingRate->calculateRate(
                    shop: $shop,
                    totalWeightGrams: $totalWeight,
                    destinationCity: $options['destination_city'] ?? null,
                    courier: $courierName,
                );
            } else {
                // Pickup (Ambil di Tempat)
                if (! empty($options['pickup_slot_id'])) {
                    $pickupSlotId = PickupSlot::where('shop_id', $shop->id)
                        ->where('id', $options['pickup_slot_id'])
                        ->where('is_active', true)
                        ->value('id');

                    if (! $pickupSlotId) {
                        throw ValidationException::withMessages([
                            'pickup_slot_id' => 'Jadwal pengambilan yang dipilih tidak tersedia.',
                        ]);
                    }
                }
                $pickupDate = $options['pickup_date'] ?? now()->addDay()->toDateString();
                $pickupCode = $this->generateUniquePickupCode();
                $shippingCost = 0;
            }

            $totalAmount = $subtotal + $shippingCost;
            $orderNumber = 'UMKM-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));

            $initialStatus = $paymentMethod === PaymentMethodType::Cash
                ? ($hasMto ? OrderStatus::Produksi : OrderStatus::Diproses)
                : OrderStatus::MenungguPembayaran;

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => $buyer->id,
                'shop_id' => $shop->id,
                'status' => $initialStatus,
                'delivery_type' => $deliveryType,
                'delivery_zone_id' => $deliveryZoneId,
                'pickup_slot_id' => $pickupSlotId,
                'pickup_date' => $pickupDate,
                'pickup_code' => $pickupCode,
                'courier_name' => $courierName,
                'shipping_address' => $options['shipping_address'] ?? $buyer->address,
                'recipient_name' => $options['recipient_name'] ?? $buyer->name,
                'recipient_phone' => $options['recipient_phone'] ?? $buyer->phone,
                'buyer_notes' => $options['buyer_notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'has_mto_items' => $hasMto,
                'estimated_ready_at' => $hasMto ? now()->addDays(max(1, $maxProductionDays)) : null,
            ]);

            foreach ($preparedItems as $itemData) {
                $order->items()->create($itemData);
            }

            $expiryMinutes = (int) config('marketplace.payment.expiry_minutes', 1440);

            $payment = Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'status' => PaymentStatus::Menunggu,
                'amount' => $totalAmount,
                'expires_at' => $paymentMethod === PaymentMethodType::Cash ? null : now()->addMinutes($expiryMinutes),
            ]);

            if ($paymentMethod === PaymentMethodType::QrisDynamic) {
                $charge = $this->paymentGateway->createQrisCharge($order, $payment);
                $payment->update([
                    'gateway_provider' => $this->paymentGateway->providerName(),
                    'gateway_reference' => $charge['reference'] ?? null,
                    'qris_payload' => $charge['qris_payload'] ?? null,
                    'qris_url' => $charge['qris_url'] ?? null,
                    'raw_webhook_payload' => $charge['raw'] ?? null,
                ]);
            }

            // Jika bayar tunai dan pesanan MTO, catat tahap produksi pertama
            if ($paymentMethod === PaymentMethodType::Cash && $hasMto) {
                $firstStage = $order->getApplicableProductionStages()->first();
                if ($firstStage) {
                    $order->productionLogs()->create([
                        'production_stage_id' => $firstStage->id,
                        'stage_name' => $firstStage->name,
                        'stage_order' => $firstStage->sort_order,
                        'notes' => 'Pesanan diterima dengan metode bayar tunai.',
                        'recorded_at' => now(),
                    ]);
                }
            }

            return $order->load(['items', 'payment', 'shop']);
        });

        return $order;
    }

    protected function generateUniquePickupCode(): string
    {
        do {
            $code = 'AMB-'.Str::upper(Str::random(5));
        } while (Order::where('pickup_code', $code)->exists());

        return $code;
    }
}
