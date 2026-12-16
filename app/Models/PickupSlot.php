<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'day_label',
        'start_time',
        'end_time',
        'quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function getDisplayLabelAttribute(): string
    {
        return "{$this->day_label} (".substr((string) $this->start_time, 0, 5).' - '.substr((string) $this->end_time, 0, 5).')';
    }
}
