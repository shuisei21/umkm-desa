<?php

namespace App\Models;

use App\Enums\SeasonalStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SeasonalCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner_path',
        'starts_at',
        'ends_at',
        'status',
        'is_global',
        'shop_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => SeasonalStatus::class,
            'is_global' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (SeasonalCollection $collection) {
            if (empty($collection->slug)) {
                $base = Str::slug($collection->name);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $collection->slug = $slug;
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(SeasonalCollectionProduct::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'seasonal_collection_products')
            ->withPivot(['id', 'approval_status', 'approved_by', 'approved_at', 'rejection_note'])
            ->withTimestamps();
    }

    public function approvedProducts(): BelongsToMany
    {
        return $this->products()
            ->wherePivot('approval_status', 'approved')
            ->where('products.is_active', true);
    }

    public function scopeCurrentlyActive($query)
    {
        $now = now();

        return $query->where('status', SeasonalStatus::Active->value)
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now);
    }

    public function isCurrentlyActive(): bool
    {
        $now = now();

        return $this->status === SeasonalStatus::Active
            && $this->starts_at !== null
            && $this->ends_at !== null
            && $this->starts_at->lte($now)
            && $this->ends_at->gte($now);
    }

    public function getBannerUrlAttribute(): ?string
    {
        if (! $this->banner_path) {
            return null;
        }

        return str_starts_with($this->banner_path, 'http')
            ? $this->banner_path
            : asset('storage/'.$this->banner_path);
    }
}
