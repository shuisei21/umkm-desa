<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Seller\Resources\ProductResource;
use App\Models\OrderItem;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SellerTopProductsWidget extends Widget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 2,
    ];

    protected string $view = 'filament.seller.widgets.seller-top-products';

    protected function getViewData(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $topProducts = OrderItem::query()
            ->selectRaw('product_id, MAX(product_name) as product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->whereHas('order', fn ($q) => $q
                ->where('shop_id', $shopId)
                ->where('status', '!=', OrderStatus::Dibatalkan->value)
            )
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'name' => $row->product_name,
                'qty' => (int) $row->total_qty,
                'revenue' => (int) $row->total_revenue,
                'url' => $row->product_id ? ProductResource::getUrl('edit', ['record' => $row->product_id]) : ProductResource::getUrl('index'),
            ]);

        return [
            'topProducts' => $topProducts,
            'productsUrl' => ProductResource::getUrl('index'),
        ];
    }
}
