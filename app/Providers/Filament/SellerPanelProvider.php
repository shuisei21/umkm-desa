<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnsureUserNotLocked;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SellerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('seller')
            ->path('penjual')
            ->brandName('KOPDES — Panel Penjual')
            ->brandLogo(fn () => view('filament.brand-logo', ['subtitle' => 'Panel Penjual UMKM']))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('images/logo-kopdes.png'))
            ->font('Plus Jakarta Sans')
            ->login(Login::class)
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => Color::Amber,
                'gray' => Color::Zinc,
                'success' => Color::Emerald,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        .kopdes-brand { display: inline-flex; align-items: center; gap: 10px; line-height: 1.15; text-decoration: none; }
                        .kopdes-brand-mark { display: inline-flex; align-items: center; justify-content: center; background: #ffffff; padding: 4px 7px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.14); flex-shrink: 0; }
                        .kopdes-brand-text { display: flex; flex-direction: column; text-align: left; }
                        .kopdes-brand-title { font-size: 14px; font-weight: 800; color: #14532d; }
                        .dark .kopdes-brand-title { color: #ecfdf5; }
                        .kopdes-brand-sub { font-size: 11px; font-weight: 600; color: #71717a; }
                        .dark .kopdes-brand-sub { color: #a1a1aa; }
                    </style>
                HTML)
            )
            ->discoverResources(in: app_path('Filament/Seller/Resources'), for: 'App\Filament\Seller\Resources')
            ->discoverPages(in: app_path('Filament/Seller/Pages'), for: 'App\Filament\Seller\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Seller/Widgets'), for: 'App\Filament\Seller\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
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
