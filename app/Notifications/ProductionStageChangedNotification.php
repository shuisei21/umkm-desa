<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\OrderProductionLog;
use App\Notifications\Channels\WhatsAppChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductionStageChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Order $order,
        public OrderProductionLog $log,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail', WhatsAppChannel::class];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => "Update Produksi: {$this->log->stage_name}",
            'message' => "Pesanan {$this->order->order_number} dari {$this->order->shop?->name} kini berada pada tahap \"{$this->log->stage_name}\"."
                .($this->log->notes ? " Catatan: {$this->log->notes}" : ''),
            'order_number' => $this->order->order_number,
            'stage_name' => $this->log->stage_name,
            'recorded_at' => $this->log->recorded_at?->toIso8601String(),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Progres Pesanan {$this->order->order_number}: {$this->log->stage_name}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Pesanan Anda ({$this->order->order_number}) dari {$this->order->shop?->name} telah diperbarui ke tahap: **{$this->log->stage_name}**.")
            ->when($this->log->notes, fn (MailMessage $mail) => $mail->line("Catatan penjual: {$this->log->notes}"))
            ->action('Lacak Pesanan', route('orders.show', $this->order->order_number))
            ->line('Terima kasih telah mendukung UMKM desa!');
    }

    public function toWhatsApp(object $notifiable): string
    {
        return "Halo {$notifiable->name}, pesanan {$this->order->order_number} ({$this->order->shop?->name}) sekarang di tahap: {$this->log->stage_name}."
            .($this->log->notes ? " Catatan: {$this->log->notes}" : '');
    }
}
