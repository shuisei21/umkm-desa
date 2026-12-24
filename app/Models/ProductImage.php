<?php

namespace App\Models;

use App\Services\ImageCompressionService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'path',
        'is_primary',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ProductImage $image) {
            if (
                $image->isDirty('path')
                && is_string($image->path)
                && $image->path !== ''
                && ! str_starts_with($image->path, 'http')
                && ! str_starts_with($image->path, 'images/')
            ) {
                if (! str_ends_with(strtolower($image->path), '.webp')) {
                    $image->path = app(ImageCompressionService::class)
                        ->compressStoredPath($image->path, maxWidth: 1200, quality: 78);
                }
            }
        });

        static::saved(function (ProductImage $image) {
            if ($image->product_id && ! static::where('product_id', $image->product_id)->where('is_primary', true)->exists()) {
                $image->forceFill(['is_primary' => true])->saveQuietly();
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        if (blank($this->path)) {
            return asset('images/default-product.svg');
        }

        if (str_starts_with($this->path, 'http')) {
            return $this->path;
        }

        if (str_starts_with($this->path, 'images/')) {
            return file_exists(public_path($this->path))
                ? asset($this->path)
                : asset('images/default-product.svg');
        }

        return Storage::disk('public')->exists($this->path)
            ? asset('storage/'.$this->path)
            : asset('images/default-product.svg');
    }
}
