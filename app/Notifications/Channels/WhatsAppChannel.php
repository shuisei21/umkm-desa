<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $message = $notification->toWhatsApp($notifiable);
        $phone = $notifiable->phone ?? null;
        $webhookUrl = (string) config('marketplace.whatsapp.webhook_url', '');

        if (! $phone) {
            return;
        }

        if ($webhookUrl === '') {
            Log::info('[WhatsApp Stub] Pesan notifikasi produksi', [
                'phone' => $phone,
                'message' => $message,
            ]);

            return;
        }

        try {
            Http::withToken((string) config('marketplace.whatsapp.api_token', ''))
                ->timeout(8)
                ->post($webhookUrl, [
                    'phone' => $phone,
                    'message' => $message,
                ]);
        } catch (Throwable $e) {
            Log::warning('Gagal mengirim notifikasi WhatsApp: '.$e->getMessage());
        }
    }
}
