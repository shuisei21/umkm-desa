<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VillageStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalRevenue = (int) Payment::where('status', PaymentStatus::Lunas->value)->sum('amount');
        $verifiedShops = Shop::where('is_verified', true)->count();
        $unverifiedShops = Shop::where('is_verified', false)->count();
        $activeProducts = Product::where('is_active', true)->count();
        $mtoProducts = Product::where('is_active', true)->where('is_made_to_order', true)->count();
        $totalOrders = Order::count();
        $lockedUsers = User::where('is_locked', true)->count();

        return [
            Stat::make('Toko UMKM Terverifikasi', $verifiedShops)
                ->description($unverifiedShops > 0 ? "{$unverifiedShops} toko menunggu verifikasi" : 'Semua toko terverifikasi')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->chart([1, 2, 2, 3, $verifiedShops])
                ->color('success'),

            Stat::make('Produk UMKM Aktif', $activeProducts)
                ->description("{$mtoProducts} produk dibuat sesuai pesanan")
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->chart([4, 7, 9, 11, $activeProducts])
                ->color('primary'),

            Stat::make('Omzet Transaksi Lunas', 'Rp '.number_format($totalRevenue, 0, ',', '.'))
                ->description("{$totalOrders} total pesanan tercatat")
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart([2, 4, 3, 6, max(1, $totalOrders)])
                ->color('warning'),

            Stat::make('Akun Terkunci', $lockedUsers)
                ->description($lockedUsers > 0 ? 'Perlu peninjauan admin desa' : 'Keamanan akun normal')
                ->descriptionIcon('heroicon-m-lock-closed')
                ->color($lockedUsers > 0 ? 'danger' : 'success'),
        ];
    }
}
