<?php

namespace App\Filament\Seller\Pages;

use App\Enums\SeasonalStatus;
use App\Models\Product;
use App\Models\SeasonalCollection;
use App\Models\SeasonalCollectionProduct;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class SeasonalSubmissions extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Etalase Musiman';

    protected static ?string $title = 'Ajukan Produk ke Etalase Musiman Desa';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.seller.pages.seasonal-submissions';

    public ?int $selectedCollectionId = null;

    public ?int $selectedProductId = null;

    public function submitProduct(): void
    {
        $shop = Auth::user()?->shop;
        if (! $shop || ! $this->selectedCollectionId || ! $this->selectedProductId) {
            Notification::make()->title('Pilih etalase dan produk terlebih dahulu.')->warning()->send();

            return;
        }

        $product = Product::where('shop_id', $shop->id)
            ->where('is_active', true)
            ->find($this->selectedProductId);

        $collection = SeasonalCollection::where('is_global', true)
            ->where('status', '!=', SeasonalStatus::Archived->value)
            ->where('ends_at', '>=', now())
            ->find($this->selectedCollectionId);

        if (! $product || ! $collection) {
            Notification::make()->title('Produk tidak aktif atau etalase musiman sudah berakhir.')->danger()->send();

            return;
        }

        $existing = SeasonalCollectionProduct::where('seasonal_collection_id', $collection->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing && $existing->approval_status === 'approved') {
            Notification::make()
                ->title('Produk ini sudah disetujui dan tampil pada etalase musiman tersebut.')
                ->info()
                ->send();

            return;
        }

        SeasonalCollectionProduct::updateOrCreate(
            [
                'seasonal_collection_id' => $collection->id,
                'product_id' => $product->id,
            ],
            [
                'approval_status' => 'pending',
                'rejection_note' => null,
            ]
        );

        Notification::make()
            ->title('Produk berhasil diajukan! Menunggu persetujuan Admin Desa.')
            ->success()
            ->send();
    }

    protected function getViewData(): array
    {
        $shop = Auth::user()?->shop;
        $productIds = $shop ? $shop->products()->pluck('id') : collect();

        return [
            'collections' => SeasonalCollection::where('is_global', true)
                ->where('status', '!=', SeasonalStatus::Archived->value)
                ->where('ends_at', '>=', now())
                ->orderBy('starts_at')
                ->get(),
            'products' => $shop ? $shop->products()->where('is_active', true)->get() : collect(),
            'submissions' => SeasonalCollectionProduct::whereIn('product_id', $productIds)
                ->with(['seasonalCollection', 'product'])
                ->latest()
                ->get(),
        ];
    }
}
