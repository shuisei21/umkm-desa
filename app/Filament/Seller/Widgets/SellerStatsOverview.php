<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Seller\Resources\OrderResource;
use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SellerStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $newOrProcessing = Order::where('shop_id', $shopId)
            ->whereIn('status', [OrderStatus::MenungguPembayaran->value, OrderStatus::Diproses->value])
            ->count();

        $inProduction = Order::where('shop_id', $shopId)
            ->where('status', OrderStatus::Produksi->value)
            ->count();

        $readyOrShipped = Order::where('shop_id', $shopId)
            ->whereIn('status', [
                OrderStatus::SiapDiambil->value,
                OrderStatus::DalamPengantaran->value,
                OrderStatus::Dikirim->value,
            ])
            ->count();

        $revenue = (int) Payment::where('status', PaymentStatus::Lunas->value)
            ->whereHas('order', fn ($q) => $q->where('shop_id', $shopId))
            ->sum('amount');

        return [
            Stat::make('Pesanan Baru / Diproses', $newOrProcessing)
                ->color('warning')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['values' => [OrderStatus::MenungguPembayaran->value, OrderStatus::Diproses->value]]],
                ])),
            Stat::make('Sedang Diproduksi', $inProduction)
                ->color('info')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['values' => [OrderStatus::Produksi->value]]],
                ])),
            Stat::make('Siap Diambil / Dikirim', $readyOrShipped)
                ->color('primary')
                ->url(OrderResource::getUrl('index', [
                    'filters' => ['status' => ['values' => [
                        OrderStatus::SiapDiambil->value,
                        OrderStatus::DalamPengantaran->value,
                        OrderStatus::Dikirim->value,
                    ]]],
                ])),
            Stat::make('Total Omzet Lunas', 'Rp '.number_format($revenue, 0, ',', '.'))
                ->color('success')
                ->url(OrderResource::getUrl('index')),
        ];
    }
}
