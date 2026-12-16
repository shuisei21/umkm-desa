<?php

namespace App\Actions\Order;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Shop;
use App\Models\User;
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

        $order = Order::where('shop_id', $shop->id)
            ->where('delivery_type', DeliveryType::Pickup->value)
            ->where('pickup_code', $normalized)
            ->with('payment')
            ->first();

        if (! $order) {
            throw ValidationException::withMessages([
                'pickup_code' => 'Kode pengambilan tidak ditemukan pada toko Anda.',
            ]);
        }

        if ($order->pickup_verified_at !== null) {
            throw ValidationException::withMessages([
                'pickup_code' => 'Kode pengambilan ini sudah pernah diverifikasi sebelumnya.',
            ]);
        }

        if ($order->payment && $order->payment->method === PaymentMethodType::Cash && $order->payment->status !== PaymentStatus::Lunas) {
            $this->confirmPayment->execute($order->payment, $actor, $cashReceivedAmount ?? $order->total_amount);
        }

        $order->update([
            'pickup_verified_at' => now(),
            'status' => OrderStatus::Selesai,
            'completed_at' => now(),
        ]);

        return $order->refresh();
    }
}
