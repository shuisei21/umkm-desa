<?php

namespace App\Filament\Seller\Widgets;

use App\Filament\Seller\Pages\SeasonalSubmissions;
use App\Models\SeasonalCollection;
use App\Models\SeasonalCollectionProduct;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SellerSeasonalStatusWidget extends Widget
{
    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = [
        'default' => 1,
        'lg' => 3,
    ];

    protected string $view = 'filament.seller.widgets.seller-seasonal-status';

    protected function getViewData(): array
    {
        $shopId = Auth::user()?->shop?->id ?? 0;

        $activeCollections = SeasonalCollection::currentlyActive()
            ->orderBy('ends_at')
            ->get();

        $submissionsByCollection = $shopId > 0 && $activeCollections->isNotEmpty()
            ? SeasonalCollectionProduct::query()
                ->whereIn('seasonal_collection_id', $activeCollections->pluck('id'))
                ->whereHas('product', fn ($q) => $q->where('shop_id', $shopId))
                ->get()
                ->groupBy('seasonal_collection_id')
            : collect();

        $collections = $activeCollections->map(function (SeasonalCollection $collection) use ($submissionsByCollection) {
            $subs = $submissionsByCollection->get($collection->id, collect());

            return [
                'name' => $collection->name,
                'endsLabel' => $collection->ends_at?->locale('id')->translatedFormat('d M Y') ?? '-',
                'approvedCount' => $subs->where('approval_status', 'approved')->count(),
                'pendingCount' => $subs->where('approval_status', 'pending')->count(),
                'rejectedCount' => $subs->where('approval_status', 'rejected')->count(),
                'totalSubmitted' => $subs->count(),
            ];
        });

        return [
            'collections' => $collections,
            'submissionsUrl' => SeasonalSubmissions::getUrl(),
        ];
    }
}
