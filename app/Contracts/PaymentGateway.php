<?php

namespace App\Contracts;

use App\Models\Order;
use App\Models\Payment;

interface PaymentGateway
{
    public function providerName(): string;

    /**
     * Create a dynamic QRIS charge and return ['reference', 'qris_payload', 'qris_url', 'raw'].
     */
    public function createQrisCharge(Order $order, Payment $payment): array;

    /**
     * Verify webhook signature authenticity.
     */
    public function verifyWebhookSignature(array $payload): bool;

    /**
     * Parse normalized webhook result: ['order_number', 'reference', 'status', 'paid_amount'].
     */
    public function parseWebhookPayload(array $payload): array;
}
