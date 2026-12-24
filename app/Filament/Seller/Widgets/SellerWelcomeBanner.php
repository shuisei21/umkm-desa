<?php

namespace App\Filament\Seller\Widgets;

use App\Filament\Seller\Pages\PickupVerification;
use App\Filament\Seller\Pages\ShopSettings;
use App\Filament\Seller\Resources\ProductionStageResource;
use App\Filament\Seller\Resources\ProductResource;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SellerWelcomeBanner extends Widget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.seller.widgets.seller-welcome-banner';

    protected function getViewData(): array
    {
        $user = Auth::user();
        $shop = $user?->shop;

        $profileComplete = $shop !== null
            && filled($shop->name)
            && filled($shop->story)
            && filled($shop->whatsapp_number)
            && filled($shop->pickup_address);

        $hasProducts = $shop !== null && $shop->products()->exists();
        $hasProductionStages = $shop !== null && $shop->productionStages()->exists();
        $hasOrders = $shop !== null && $shop->orders()->exists();

        $checklist = [
            [
                'label' => 'Lengkapi profil toko',
                'hint' => $profileComplete ? 'Profil, kontak & titik ambil lengkap' : 'Isi cerita UMKM, WhatsApp & lokasi ambil',
                'done' => $profileComplete,
                'url' => ShopSettings::getUrl(),
            ],
            [
                'label' => 'Tambah produk',
                'hint' => $hasProducts ? 'Produk sudah tayang di katalog' : 'Unggah produk pertama Anda',
                'done' => $hasProducts,
                'url' => ProductResource::getUrl('create'),
            ],
            [
                'label' => 'Atur tahapan produksi',
                'hint' => $hasProductionStages ? 'Tahapan produksi sudah siap dipakai' : 'Susun tahapan produksi untuk produk pesanan',
                'done' => $hasProductionStages,
                'url' => ProductionStageResource::getUrl('index'),
            ],
        ];

        $completedCount = collect($checklist)->where('done', true)->count();
        $showChecklist = ! $hasOrders || $completedCount < count($checklist);

        return [
            'sellerName' => $user?->name ?? 'Penjual UMKM',
            'avatarUrl' => $user?->avatar_url,
            'initials' => $user?->initials ?? 'PU',
            'shopName' => $shop?->name ?? 'Toko UMKM Anda',
            'villageName' => $shop?->village_name,
            'todayLabel' => now()->locale('id')->translatedFormat('l, d F Y'),
            'createProductUrl' => ProductResource::getUrl('create'),
            'pickupVerificationUrl' => PickupVerification::getUrl(),
            'showChecklist' => $showChecklist,
            'checklist' => $checklist,
            'completedCount' => $completedCount,
        ];
    }
}
