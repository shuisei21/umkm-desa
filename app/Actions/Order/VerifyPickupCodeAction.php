<?php

namespace App\Actions\Order;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifyPickupCodeAction
{
    public function __construct(
        protected ConfirmPaymentAction $confirmPayment,
    ) {}

    /**
     * @throws ValidationException
     */
    public function execute(Shop $shop, string $pickupCode, User $actor, ?int $cashReceivedAmount = null): Order
    {
        $normalized = mb_strtoupper(trim($pickupCode));

        return DB::transaction(function () use ($shop, $normalized, $actor, $cashReceivedAmount) {
            $candidate = Order::where('shop_id', $shop->id)
                ->where('delivery_type', DeliveryType::Pickup->value)
                ->where('pickup_code', $normalized)
                ->with('payment')
                ->first();

            if (! $candidate) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Kode pengambilan tidak ditemukan pada toko Anda.',
                ]);
            }

            // Urutan lock konsisten: Payment dulu, baru Order (selaras dengan ConfirmPaymentAction)
            $lockedPayment = $candidate->payment
                ? Payment::whereKey($candidate->payment->id)->lockForUpdate()->first()
                : null;

            /** @var Order $order */
            $order = Order::whereKey($candidate->id)->lockForUpdate()->firstOrFail();

            if ($order->pickup_verified_at !== null || $order->status === OrderStatus::Selesai) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Kode pengambilan ini sudah pernah diverifikasi atau pesanan telah selesai.',
                ]);
            }

            if ($order->status === OrderStatus::Dibatalkan) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Pesanan ini telah dibatalkan dan tidak dapat diambil.',
                ]);
            }

            if ($lockedPayment && in_array($lockedPayment->status, [PaymentStatus::Kedaluwarsa, PaymentStatus::Gagal], true)) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Pembayaran pesanan ini telah kedaluwarsa atau gagal sehingga tidak dapat diambil.',
                ]);
            }

            if ($lockedPayment && $lockedPayment->method !== PaymentMethodType::Cash && $lockedPayment->status !== PaymentStatus::Lunas) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Pembayaran non-tunai untuk pesanan ini belum lunas.',
                ]);
            }

            if ($lockedPayment && $lockedPayment->method === PaymentMethodType::Cash && $lockedPayment->status !== PaymentStatus::Lunas) {
                $this->confirmPayment->execute($lockedPayment, $actor, $cashReceivedAmount ?? $order->total_amount);
            }

            $order->update([
                'pickup_verified_at' => now(),
                'status' => OrderStatus::Selesai,
                'completed_at' => now(),
            ]);

            return $order->refresh();
        });
    }
}
