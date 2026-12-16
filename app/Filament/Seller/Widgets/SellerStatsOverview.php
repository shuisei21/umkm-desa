<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SellerStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $revenue = (int) Payment::where('status', PaymentStatus::Lunas->value)
            ->whereHas('order', fn ($q) => $q->where('shop_id', $shopId))
            ->sum('amount');

        return [
            Stat::make('Pesanan Baru / Diproses', Order::where('shop_id', $shopId)->whereIn('status', [OrderStatus::MenungguPembayaran->value, OrderStatus::Diproses->value])->count())
                ->color('warning'),
            Stat::make('Sedang Diproduksi', Order::where('shop_id', $shopId)->where('status', OrderStatus::Produksi->value)->count())
                ->color('info'),
            Stat::make('Siap Diambil / Dikirim', Order::where('shop_id', $shopId)->whereIn('status', [OrderStatus::SiapDiambil->value, OrderStatus::DalamPengantaran->value, OrderStatus::Dikirim->value])->count())
                ->color('primary'),
            Stat::make('Total Omzet Lunas', 'Rp '.number_format($revenue, 0, ',', '.'))
                ->color('success'),
        ];
    }
}
