<?php

namespace App\Http\Controllers\Webhook;

use App\Actions\Order\ConfirmPaymentAction;
use App\Contracts\PaymentGateway;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    public function handle(
        Request $request,
        PaymentGateway $gateway,
        ConfirmPaymentAction $confirmPayment,
    ): JsonResponse {
        $payload = $request->all();

        if (! $gateway->verifyWebhookSignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $parsed = $gateway->parseWebhookPayload($payload);
        $orderNumber = $parsed['order_number'] ?? '';

        /** @var Order|null $order */
        $order = Order::where('order_number', $orderNumber)->with('payment')->first();
        if (! $order || ! $order->payment) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        /** @var Payment $payment */
        $payment = $order->payment;

        // Idempotent check
        if ($payment->status === PaymentStatus::Lunas) {
            return response()->json([
                'message' => 'Pembayaran sudah tercatat lunas sebelumnya.',
                'idempotent' => true,
            ], 200);
        }

        /** @var PaymentStatus $newStatus */
        $newStatus = $parsed['status'];

        if ($newStatus === PaymentStatus::Lunas) {
            $confirmPayment->execute(
                payment: $payment,
                actor: null,
                paidAmount: $parsed['paid_amount'] ?: $payment->amount,
                webhookPayload: $payload,
            );
        } elseif (in_array($newStatus, [PaymentStatus::Gagal, PaymentStatus::Kedaluwarsa], true)) {
            DB::transaction(function () use ($payment, $newStatus, $payload) {
                // Urutan lock konsisten: Payment dulu, baru Order
                $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->first();
                if (
                    ! $lockedPayment
                    || in_array($lockedPayment->status, [PaymentStatus::Lunas, PaymentStatus::Gagal, PaymentStatus::Kedaluwarsa], true)
                ) {
                    return;
                }

                $lockedOrder = Order::whereKey($lockedPayment->order_id)
                    ->with('items.product')
                    ->lockForUpdate()
                    ->first();

                $lockedPayment->update([
                    'status' => $newStatus,
                    'raw_webhook_payload' => $payload,
                ]);

                if ($lockedOrder && $lockedOrder->status === OrderStatus::MenungguPembayaran) {
                    $lockedOrder->update(['status' => OrderStatus::Dibatalkan]);
                    foreach ($lockedOrder->items as $item) {
                        $item->product?->increment('stock', $item->quantity);
                    }
                }
            });
        }

        return response()->json([
            'message' => 'Webhook berhasil diproses.',
            'status' => $payment->refresh()->status->value,
        ], 200);
    }
}
