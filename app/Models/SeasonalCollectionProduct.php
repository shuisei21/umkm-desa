<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeasonalCollectionProduct extends Model
{
    protected $fillable = [
        'seasonal_collection_id',
        'product_id',
        'approval_status',
        'approved_by',
        'approved_at',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
        ];
    }

    public function seasonalCollection(): BelongsTo
    {
        return $this->belongsTo(SeasonalCollection::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
