<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'weight_grams',
        'unit',
        'is_made_to_order',
        'production_days',
        'is_featured',
        'is_active',
        'rating_avg',
        'reviews_count',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'weight_grams' => 'integer',
            'is_made_to_order' => 'boolean',
            'production_days' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'rating_avg' => 'decimal:2',
            'reviews_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $base = Str::slug($product->name);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $product->slug = $slug;
            }
        });
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    public function productionStages(): HasMany
    {
        return $this->hasMany(ProductionStage::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_visible', true)->latest();
    }

    public function seasonalCollections(): BelongsToMany
    {
        return $this->belongsToMany(SeasonalCollection::class, 'seasonal_collection_products')
            ->withPivot(['approval_status', 'approved_by', 'approved_at', 'rejection_note'])
            ->withTimestamps();
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->images->first();
        if (! $image || blank($image->path)) {
            return asset('images/default-product.svg');
        }

        if (str_starts_with($image->path, 'http')) {
            return $image->path;
        }

        if (str_starts_with($image->path, 'images/')) {
            return file_exists(public_path($image->path))
                ? asset($image->path)
                : asset('images/default-product.svg');
        }

        return Storage::disk('public')->exists($image->path)
            ? asset('storage/'.$image->path)
            : asset('images/default-product.svg');
    }

    public function getWhatsappOrderUrlAttribute(): string
    {
        $base = $this->shop?->whatsapp_url ?? 'https://wa.me/';
        $text = "Halo {$this->shop?->name}, saya tertarik memesan produk *{$this->name}* (Rp ".number_format($this->price, 0, ',', '.')."). Apakah tersedia?";

        return $base.'?text='.urlencode($text);
    }

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->whereHas('shop', fn ($q) => $q->where('is_active', true)->where('is_verified', true));
    }

    public function recalculateRating(): void
    {
        $stats = $this->reviews()->selectRaw('COUNT(*) as cnt, COALESCE(AVG(rating), 0) as avg_rating')->first();
        $this->update([
            'reviews_count' => (int) ($stats->cnt ?? 0),
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
        ]);
    }
}
