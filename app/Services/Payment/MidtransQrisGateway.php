<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class MidtransQrisGateway implements PaymentGateway
{
    public function providerName(): string
    {
        return 'midtrans';
    }

    public function createQrisCharge(Order $order, Payment $payment): array
    {
        $serverKey = (string) config('marketplace.payment.midtrans.server_key', '');
        $isProduction = (bool) config('marketplace.payment.midtrans.is_production', false);
        $endpoint = $isProduction
            ? (string) config('marketplace.payment.midtrans.production_url')
            : (string) config('marketplace.payment.midtrans.sandbox_url');

        // Jika server key real belum diisi atau masih demo/testing, gunakan respon sandbox lokal
        if ($serverKey === '' || str_contains($serverKey, 'sandbox-demo-key') || app()->environment('testing')) {
            return $this->buildSandboxStubResponse($order);
        }

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->post($endpoint, [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $order->order_number,
                        'gross_amount' => (int) $payment->amount,
                    ],
                    'qris' => [
                        'acquirer' => 'gopay',
                    ],
                ]);

            if ($response->successful()) {
                $body = $response->json();
                $actions = collect($body['actions'] ?? []);
                $qrAction = $actions->firstWhere('name', 'generate-qr-code');

                return [
                    'reference' => (string) ($body['transaction_id'] ?? $order->order_number),
                    'qris_payload' => (string) ($body['qr_string'] ?? ''),
                    'qris_url' => (string) ($qrAction['url'] ?? ''),
                    'raw' => $body,
                ];
            }
        } catch (Throwable) {
            // Fall back to sandbox stub if remote sandbox is unreachable
        }

        return $this->buildSandboxStubResponse($order);
    }

    public function verifyWebhookSignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('marketplace.payment.midtrans.server_key', '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $serverKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function parseWebhookPayload(array $payload): array
    {
        $txStatus = (string) ($payload['transaction_status'] ?? '');

        $mappedStatus = match ($txStatus) {
            'settlement', 'capture' => PaymentStatus::Lunas,
            'pending' => PaymentStatus::Menunggu,
            'expire' => PaymentStatus::Kedaluwarsa,
            default => PaymentStatus::Gagal,
        };

        return [
            'order_number' => (string) ($payload['order_id'] ?? ''),
            'reference' => (string) ($payload['transaction_id'] ?? ''),
            'status' => $mappedStatus,
            'paid_amount' => (int) round((float) ($payload['gross_amount'] ?? 0)),
        ];
    }

    protected function buildSandboxStubResponse(Order $order): array
    {
        $ref = 'MID-SB-'.Str::upper(Str::random(10));
        $qrString = '00020101021226610016ID.CO.UMKMDESA.WWW01189360091430000000000215'.$order->order_number.'5406'.$order->total_amount.'5802ID5910UMKM DESA6304ABCD';

        return [
            'reference' => $ref,
            'qris_payload' => $qrString,
            'qris_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data='.urlencode($qrString),
            'raw' => [
                'sandbox_mode' => true,
                'order_id' => $order->order_number,
                'transaction_id' => $ref,
            ],
        ];
    }
}
