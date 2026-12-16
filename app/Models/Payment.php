<?php

namespace App\Models;

use App\Enums\PaymentMethodType;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'method',
        'status',
        'amount',
        'gateway_provider',
        'gateway_reference',
        'qris_payload',
        'qris_url',
        'proof_image_path',
        'paid_amount',
        'paid_at',
        'expires_at',
        'confirmed_by',
        'raw_webhook_payload',
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethodType::class,
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'paid_amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
            'raw_webhook_payload' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function getProofImageUrlAttribute(): ?string
    {
        if (! $this->proof_image_path) {
            return null;
        }

        return str_starts_with($this->proof_image_path, 'http')
            ? $this->proof_image_path
            : asset('storage/'.$this->proof_image_path);
    }
}
