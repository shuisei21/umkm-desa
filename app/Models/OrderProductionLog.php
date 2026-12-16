<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderProductionLog extends Model
{
    protected $fillable = [
        'order_id',
        'production_stage_id',
        'stage_name',
        'stage_order',
        'notes',
        'photo_path',
        'updated_by',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'stage_order' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(ProductionStage::class, 'production_stage_id');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return str_starts_with($this->photo_path, 'http')
            ? $this->photo_path
            : asset('storage/'.$this->photo_path);
    }
}
