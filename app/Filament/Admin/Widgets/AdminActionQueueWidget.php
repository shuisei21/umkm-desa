<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\PaymentStatus;
use App\Filament\Admin\Pages\LockedAccounts;
use App\Filament\Admin\Resources\OrderResource;
use App\Filament\Admin\Resources\SeasonalSubmissionResource;
use App\Filament\Admin\Resources\ShopResource;
use App\Models\Payment;
use App\Models\SeasonalCollectionProduct;
use App\Models\Shop;
use App\Models\User;
use Filament\Widgets\Widget;

class AdminActionQueueWidget extends Widget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.admin.widgets.admin-action-queue';

    protected function getViewData(): array
    {
        return [
            'queues' => [
                [
                    'label' => 'Verifikasi Toko UMKM',
                    'count' => Shop::where('is_verified', false)->count(),
                    'hint' => 'Toko baru menunggu persetujuan',
                    'url' => ShopResource::getUrl('index'),
                    'tone' => 'amber',
                ],
                [
                    'label' => 'Persetujuan Etalase Musiman',
                    'count' => SeasonalCollectionProduct::where('approval_status', 'pending')->count(),
                    'hint' => 'Produk diajukan penjual',
                    'url' => SeasonalSubmissionResource::getUrl('index'),
                    'tone' => 'emerald',
                ],
                [
                    'label' => 'Konfirmasi Pembayaran QRIS',
                    'count' => Payment::where('status', PaymentStatus::MenungguKonfirmasi->value)->count(),
                    'hint' => 'Bukti bayar menunggu cek',
                    'url' => OrderResource::getUrl('index'),
                    'tone' => 'sky',
                ],
                [
                    'label' => 'Akun Terkunci (3x Gagal)',
                    'count' => User::where('is_locked', true)->count(),
                    'hint' => 'Butuh buka kunci admin',
                    'url' => LockedAccounts::getUrl(),
                    'tone' => 'red',
                ],
            ],
        ];
    }
}
