<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'story',
        'village_name',
        'address',
        'whatsapp_number',
        'pickup_address',
        'opening_hours',
        'logo_path',
        'banner_path',
        'is_verified',
        'verified_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Shop $shop) {
            if (empty($shop->slug)) {
                $base = Str::slug($shop->name);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $shop->slug = $slug;
            }
        });

        static::created(function (Shop $shop) {
            $shop->ensureDefaultProductionStages();
        });
    }

    public function ensureDefaultProductionStages(): void
    {
        if ($this->productionStages()->whereNull('product_id')->exists()) {
            return;
        }

        foreach (config('marketplace.default_production_stages', []) as $index => $stageName) {
            $this->productionStages()->create([
                'name' => $stageName,
                'sort_order' => $index + 1,
                'is_default' => true,
            ]);
        }
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function deliveryMethods(): HasMany
    {
        return $this->hasMany(DeliveryMethod::class);
    }

    public function deliveryZones(): HasMany
    {
        return $this->hasMany(DeliveryZone::class);
    }

    public function pickupSlots(): HasMany
    {
        return $this->hasMany(PickupSlot::class);
    }

    public function productionStages(): HasMany
    {
        return $this->hasMany(ProductionStage::class)->orderBy('sort_order');
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(ShopPaymentMethod::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActiveAndVerified($query)
    {
        return $query->where('is_active', true)->where('is_verified', true);
    }

    public function getWhatsappUrlAttribute(): string
    {
        $number = preg_replace('/[^0-9]/', '', $this->whatsapp_number ?? '');
        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return 'https://wa.me/'.$number;
    }
}
