<?php

namespace App\Filament\Seller\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Seller\Pages\PickupVerification;
use App\Filament\Seller\Resources\OrderResource;
use App\Filament\Seller\Resources\ProductResource;
use App\Models\Order;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SellerActionNeededWidget extends Widget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.seller.widgets.seller-action-needed';

    protected function getViewData(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $newOrdersCount = Order::where('shop_id', $shopId)
            ->whereIn('status', [OrderStatus::MenungguPembayaran->value, OrderStatus::Diproses->value])
            ->count();

        $dueSoonProductionCount = Order::where('shop_id', $shopId)
            ->where('status', OrderStatus::Produksi->value)
            ->whereNotNull('estimated_ready_at')
            ->where('estimated_ready_at', '<=', now()->addDays(2))
            ->count();

        $readyForPickupCount = Order::where('shop_id', $shopId)
            ->where('status', OrderStatus::SiapDiambil->value)
            ->count();

        $hasAnyOrders = Order::where('shop_id', $shopId)->exists();
        $totalUrgent = $newOrdersCount + $dueSoonProductionCount + $readyForPickupCount;

        return [
            'hasAnyOrders' => $hasAnyOrders,
            'totalUrgent' => $totalUrgent,
            'productsUrl' => ProductResource::getUrl('index'),
            'items' => [
                [
                    'label' => 'Pesanan baru',
                    'count' => $newOrdersCount,
                    'hint' => 'Menunggu konfirmasi atau diproses',
                    'url' => OrderResource::getUrl('index', [
                        'filters' => ['status' => ['values' => [OrderStatus::MenungguPembayaran->value, OrderStatus::Diproses->value]]],
                    ]),
                    'tone' => $newOrdersCount > 0 ? 'amber' : 'emerald',
                ],
                [
                    'label' => 'Produksi mendekati tenggat',
                    'count' => $dueSoonProductionCount,
                    'hint' => 'Estimasi selesai dalam 2 hari atau lewat',
                    'url' => OrderResource::getUrl('index', [
                        'filters' => ['status' => ['values' => [OrderStatus::Produksi->value]]],
                    ]),
                    'tone' => $dueSoonProductionCount > 0 ? 'red' : 'emerald',
                ],
                [
                    'label' => 'Pesanan siap diambil',
                    'count' => $readyForPickupCount,
                    'hint' => 'Verifikasi kode saat pembeli datang',
                    'url' => PickupVerification::getUrl(),
                    'tone' => $readyForPickupCount > 0 ? 'sky' : 'emerald',
                ],
            ],
        ];
    }
}
