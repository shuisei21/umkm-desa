<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\ProfilePage;
use App\Http\Middleware\EnsureUserNotLocked;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('KOPDES UMKM — Admin Desa')
            ->brandLogo(fn () => view('filament.brand-logo', ['subtitle' => 'Admin Desa']))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('images/logo-kopdes.svg'))
            ->font('Instrument Sans')
            ->darkMode(false)
            ->login(Login::class)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Stone,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Red,
                'info' => Color::Sky,
            ])
            ->navigationGroups([
                NavigationGroup::make('Manajemen UMKM'),
                NavigationGroup::make('Etalase & Promosi'),
                NavigationGroup::make('Transaksi & Keamanan'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(view('filament.custom-styles')->render())
            )
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->userMenuItems([
                'profile' => Action::make('profile')
                    ->label('Profil & Foto')
                    ->url(fn (): string => ProfilePage::getUrl())
                    ->icon('heroicon-o-user-circle'),
            ])
            ->pages([
                Dashboard::class,
                ProfilePage::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->widgets([])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
                EnsureUserNotLocked::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
