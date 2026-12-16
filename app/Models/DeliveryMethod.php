<?php

namespace App\Models;

use App\Enums\DeliveryType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'type',
        'is_enabled',
        'flat_rate',
        'use_rajaongkir',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => DeliveryType::class,
            'is_enabled' => 'boolean',
            'flat_rate' => 'integer',
            'use_rajaongkir' => 'boolean',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }
}
