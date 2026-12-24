<?php

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Pages\LockedAccounts;
use App\Filament\Admin\Resources\ProductResource;
use App\Filament\Admin\Resources\SeasonalSubmissionResource;
use App\Filament\Admin\Resources\ShopResource;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class AdminWelcomeBanner extends Widget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.admin.widgets.admin-welcome-banner';

    protected function getViewData(): array
    {
        $user = Auth::user();

        return [
            'adminName' => $user?->name ?? 'Admin Desa',
            'avatarUrl' => $user?->avatar_url,
            'initials' => $user?->initials ?? 'AD',
            'todayLabel' => now()->locale('id')->translatedFormat('l, d F Y'),
            'createProductUrl' => ProductResource::getUrl('create'),
            'shopsUrl' => ShopResource::getUrl('index'),
            'submissionsUrl' => SeasonalSubmissionResource::getUrl('index'),
            'lockedUrl' => LockedAccounts::getUrl(),
            'storefrontUrl' => route('home'),
        ];
    }
}
