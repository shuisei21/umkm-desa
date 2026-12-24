<?php

namespace App\Filament\Seller\Widgets;

use App\Filament\Seller\Resources\ProductResource;
use App\Models\Product;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SellerLowStockWidget extends Widget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 3,
    ];

    protected string $view = 'filament.seller.widgets.seller-low-stock';

    protected function getViewData(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $hasAnyProducts = $shopId > 0 && Product::where('shop_id', $shopId)->exists();

        $lowStockProducts = $shopId > 0
            ? Product::where('shop_id', $shopId)
                ->where('is_active', true)
                ->where('stock', '<=', 10)
                ->orderBy('stock')
                ->limit(6)
                ->get()
                ->map(fn (Product $product) => [
                    'name' => $product->name,
                    'stock' => (int) $product->stock,
                    'unit' => $product->unit ?: 'unit',
                    'url' => ProductResource::getUrl('edit', ['record' => $product]),
                ])
            : collect();

        return [
            'hasAnyProducts' => $hasAnyProducts,
            'lowStockProducts' => $lowStockProducts,
            'productsUrl' => ProductResource::getUrl('index'),
            'createProductUrl' => ProductResource::getUrl('create'),
        ];
    }
}
