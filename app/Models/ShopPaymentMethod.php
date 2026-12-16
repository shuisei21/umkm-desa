<?php

namespace App\Models;

use App\Enums\PaymentMethodType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopPaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'method',
        'is_enabled',
        'qris_image_path',
        'account_label',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethodType::class,
            'is_enabled' => 'boolean',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function getQrisImageUrlAttribute(): ?string
    {
        if (! $this->qris_image_path) {
            return null;
        }

        return str_starts_with($this->qris_image_path, 'http')
            ? $this->qris_image_path
            : asset('storage/'.$this->qris_image_path);
    }
}
