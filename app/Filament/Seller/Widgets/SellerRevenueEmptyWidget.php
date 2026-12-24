<?php

namespace App\Filament\Seller\Widgets;

use App\Filament\Seller\Resources\ProductResource;
use Filament\Widgets\Widget;

class SellerRevenueEmptyWidget extends Widget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 4,
    ];

    protected string $view = 'filament.seller.widgets.seller-empty-card';

    public static function canView(): bool
    {
        return ! SellerRevenueChartWidget::canView();
    }

    protected function getViewData(): array
    {
        return [
            'title' => 'Omzet 30 Hari Terakhir',
            'message' => 'Belum ada transaksi lunas dalam 30 hari terakhir. Lengkapi foto dan deskripsi produk agar lebih mudah ditemukan pembeli.',
            'ctaLabel' => 'Kelola Produk',
            'ctaUrl' => ProductResource::getUrl('index'),
        ];
    }
}
