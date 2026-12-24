<?php

namespace App\Filament\Seller\Widgets;

use App\Filament\Seller\Resources\ProductResource;
use Filament\Widgets\Widget;

class SellerRecentOrdersEmptyWidget extends Widget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.seller.widgets.seller-empty-card';

    public static function canView(): bool
    {
        return ! SellerRecentOrdersWidget::canView();
    }

    protected function getViewData(): array
    {
        return [
            'title' => 'Pesanan Terbaru',
            'message' => 'Belum ada pesanan. Lengkapi produk agar mudah ditemukan.',
            'ctaLabel' => 'Kelola Produk',
            'ctaUrl' => ProductResource::getUrl('index'),
        ];
    }
}
