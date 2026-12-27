<?php

namespace App\Actions\Order;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ConfirmPaymentAction
{
    public function execute(Payment $payment, ?User $actor = null, ?int $paidAmount = null, ?array $webhookPayload = null): Payment
    {
        return DB::transaction(function () use ($payment, $actor, $paidAmount, $webhookPayload) {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            // Idempotent: jika sudah lunas, tidak perlu diproses ulang
            if ($lockedPayment->status === PaymentStatus::Lunas) {
                return $lockedPayment;
            }

            /** @var Order $order */
            $order = $lockedPayment->order()->lockForUpdate()->firstOrFail();

            // Guard status terminal: jangan melunasi pembayaran kedaluwarsa/gagal atau pesanan dibatalkan
            if (
                in_array($lockedPayment->status, [PaymentStatus::Kedaluwarsa, PaymentStatus::Gagal], true)
                || $order->status === OrderStatus::Dibatalkan
            ) {
                return $lockedPayment;
            }

            $lockedPayment->update([
                'status' => PaymentStatus::Lunas,
                'paid_amount' => $paidAmount ?? $lockedPayment->amount,
                'paid_at' => now(),
                'confirmed_by' => $actor?->id,
                'raw_webhook_payload' => $webhookPayload ?? $lockedPayment->raw_webhook_payload,
            ]);

            if ($order->status === OrderStatus::MenungguPembayaran) {
                $nextStatus = $order->has_mto_items ? OrderStatus::Produksi : OrderStatus::Diproses;

                $order->update([
                    'status' => $nextStatus,
                    'estimated_ready_at' => $order->has_mto_items && ! $order->estimated_ready_at
                        ? now()->addDays(max(1, (int) $order->items()->max('production_days')))
                        : $order->estimated_ready_at,
                ]);

                if ($order->has_mto_items && ! $order->productionLogs()->exists()) {
                    $firstStage = $order->getApplicableProductionStages()->first();
                    if ($firstStage) {
                        $order->productionLogs()->create([
                            'production_stage_id' => $firstStage->id,
                            'stage_name' => $firstStage->name,
                            'stage_order' => $firstStage->sort_order,
                            'notes' => 'Pembayaran lunas, pesanan masuk antrean produksi.',
                            'updated_by' => $actor?->id,
                            'recorded_at' => now(),
                        ]);
                    }
                }
            }

            return $lockedPayment->refresh();
        });
    }
}
