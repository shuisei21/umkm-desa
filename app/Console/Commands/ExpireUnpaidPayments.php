<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireUnpaidPayments extends Command
{
    protected $signature = 'payments:expire';

    protected $description = 'Menandai pembayaran melewati batas waktu menjadi kedaluwarsa dan mengembalikan stok produk';

    public function handle(): int
    {
        $expiredIds = Payment::query()
            ->where('status', PaymentStatus::Menunggu->value)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        $count = 0;

        foreach ($expiredIds as $paymentId) {
            DB::transaction(function () use ($paymentId, &$count) {
                // Urutan lock konsisten: Payment dulu, baru Order
                $payment = Payment::whereKey($paymentId)->lockForUpdate()->first();
                if (! $payment || $payment->status !== PaymentStatus::Menunggu) {
                    return;
                }

                $order = Order::whereKey($payment->order_id)
                    ->with('items.product')
                    ->lockForUpdate()
                    ->first();

                $payment->update(['status' => PaymentStatus::Kedaluwarsa]);

                if ($order && $order->status === OrderStatus::MenungguPembayaran) {
                    $order->update(['status' => OrderStatus::Dibatalkan]);
                    foreach ($order->items as $item) {
                        $item->product?->increment('stock', $item->quantity);
                    }
                }

                $count++;
            });
        }

        $this->info("Selesai memproses {$count} pembayaran kedaluwarsa.");

        return self::SUCCESS;
    }
}
