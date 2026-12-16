<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Http\Middleware\EnsureUserNotLocked;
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
            ->favicon(asset('images/logo-kopdes.png'))
            ->font('Plus Jakarta Sans')
            ->login(Login::class)
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->colors([
                'primary' => Color::Emerald,
                'gray' => Color::Zinc,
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
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        /* Brand Logo (Sidebar & Login) */
                        .kopdes-brand {
                            display: inline-flex;
                            align-items: center;
                            gap: 10px;
                            line-height: 1.15;
                            text-decoration: none;
                        }
                        .kopdes-brand-mark {
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            background: #ffffff;
                            padding: 4px 7px;
                            border-radius: 10px;
                            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.14);
                            flex-shrink: 0;
                        }
                        .kopdes-brand-text {
                            display: flex;
                            flex-direction: column;
                            text-align: left;
                        }
                        .kopdes-brand-title {
                            font-size: 14px;
                            font-weight: 800;
                            letter-spacing: -0.01em;
                            color: #14532d;
                        }
                        .dark .kopdes-brand-title {
                            color: #ecfdf5;
                        }
                        .kopdes-brand-sub {
                            font-size: 11px;
                            font-weight: 600;
                            color: #71717a;
                        }
                        .dark .kopdes-brand-sub {
                            color: #a1a1aa;
                        }

                        /* Login card polish */
                        .fi-simple-main {
                            border-radius: 1.25rem !important;
                            box-shadow: 0 18px 40px -16px rgba(0, 0, 0, 0.35) !important;
                        }
                        .fi-simple-header {
                            gap: 0.75rem;
                        }

                        /* Topbar subtle accent */
                        .fi-topbar {
                            border-top: 2px solid #10b981;
                        }

                        /* Dashboard Hero Welcome Card */
                        .kopdes-hero {
                            position: relative;
                            overflow: hidden;
                            border-radius: 16px;
                            padding: 24px 28px;
                            background: linear-gradient(135deg, #064e3b 0%, #0f5132 55%, #1e3a2f 100%);
                            color: #ffffff;
                            border: 1px solid rgba(255, 255, 255, 0.08);
                            box-shadow: 0 10px 28px -14px rgba(6, 78, 59, 0.55);
                        }
                        .kopdes-hero-inner {
                            display: flex;
                            flex-wrap: wrap;
                            align-items: center;
                            justify-content: space-between;
                            gap: 20px;
                        }
                        .kopdes-hero-eyebrow {
                            font-size: 11px;
                            font-weight: 700;
                            letter-spacing: 0.08em;
                            text-transform: uppercase;
                            color: #a7f3d0;
                            margin: 0 0 6px 0;
                        }
                        .kopdes-hero-title {
                            font-size: 24px;
                            font-weight: 800;
                            letter-spacing: -0.02em;
                            color: #ffffff;
                            margin: 0 0 6px 0;
                        }
                        .kopdes-hero-desc {
                            font-size: 13.5px;
                            line-height: 1.55;
                            color: rgba(236, 253, 245, 0.85);
                            margin: 0;
                            max-width: 580px;
                        }
                        .kopdes-hero-actions {
                            display: flex;
                            flex-wrap: wrap;
                            gap: 10px;
                        }
                        .kopdes-btn-primary {
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            padding: 10px 16px;
                            border-radius: 10px;
                            background: #f59e0b;
                            color: #18181b;
                            font-size: 13px;
                            font-weight: 800;
                            text-decoration: none;
                            transition: background 0.15s ease, transform 0.15s ease;
                        }
                        .kopdes-btn-primary:hover {
                            background: #fbbf24;
                            transform: translateY(-1px);
                        }
                        .kopdes-btn-ghost {
                            display: inline-flex;
                            align-items: center;
                            gap: 6px;
                            padding: 10px 16px;
                            border-radius: 10px;
                            background: rgba(255, 255, 255, 0.12);
                            color: #ffffff;
                            border: 1px solid rgba(255, 255, 255, 0.18);
                            font-size: 13px;
                            font-weight: 700;
                            text-decoration: none;
                            transition: background 0.15s ease;
                        }
                        .kopdes-btn-ghost:hover {
                            background: rgba(255, 255, 255, 0.2);
                        }

                        /* Action Queue Widget */
                        .kopdes-panel {
                            border-radius: 16px;
                            padding: 20px 22px;
                            background: #ffffff;
                            border: 1px solid #e4e4e7;
                            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
                        }
                        .dark .kopdes-panel {
                            background: #18181b;
                            border-color: rgba(255, 255, 255, 0.08);
                        }
                        .kopdes-panel-title {
                            font-size: 15px;
                            font-weight: 800;
                            color: #18181b;
                            margin: 0 0 2px 0;
                        }
                        .dark .kopdes-panel-title {
                            color: #fafafa;
                        }
                        .kopdes-panel-sub {
                            font-size: 12.5px;
                            color: #71717a;
                            margin: 0 0 16px 0;
                        }
                        .dark .kopdes-panel-sub {
                            color: #a1a1aa;
                        }
                        .kopdes-queue-grid {
                            display: grid;
                            grid-template-columns: repeat(4, minmax(0, 1fr));
                            gap: 12px;
                        }
                        @media (max-width: 1024px) {
                            .kopdes-queue-grid {
                                grid-template-columns: repeat(2, minmax(0, 1fr));
                            }
                        }
                        @media (max-width: 640px) {
                            .kopdes-queue-grid {
                                grid-template-columns: 1fr;
                            }
                        }
                        .kopdes-queue-card {
                            display: flex;
                            flex-direction: column;
                            justify-content: space-between;
                            gap: 12px;
                            padding: 15px 16px;
                            border-radius: 12px;
                            background: #f8fafc;
                            border: 1px solid #e4e4e7;
                            text-decoration: none;
                            transition: border-color 0.15s ease, background 0.15s ease, transform 0.15s ease;
                        }
                        .dark .kopdes-queue-card {
                            background: #222226;
                            border-color: rgba(255, 255, 255, 0.08);
                        }
                        .kopdes-queue-card:hover {
                            border-color: #10b981;
                            transform: translateY(-1px);
                        }
                        .kopdes-queue-top {
                            display: flex;
                            align-items: flex-start;
                            justify-content: space-between;
                            gap: 10px;
                        }
                        .kopdes-queue-label {
                            font-size: 13.5px;
                            font-weight: 700;
                            color: #18181b;
                            margin: 0;
                        }
                        .dark .kopdes-queue-label {
                            color: #f4f4f5;
                        }
                        .kopdes-badge {
                            display: inline-flex;
                            align-items: center;
                            justify-content: center;
                            min-width: 26px;
                            height: 26px;
                            padding: 0 8px;
                            border-radius: 9999px;
                            font-size: 12px;
                            font-weight: 800;
                            flex-shrink: 0;
                        }
                        .kopdes-badge-amber { background: rgba(245, 158, 11, 0.18); color: #f59e0b; }
                        .kopdes-badge-emerald { background: rgba(16, 185, 129, 0.18); color: #10b981; }
                        .kopdes-badge-sky { background: rgba(14, 165, 233, 0.18); color: #38bdf8; }
                        .kopdes-badge-red { background: rgba(239, 68, 68, 0.18); color: #f87171; }
                        .kopdes-queue-foot {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            font-size: 12px;
                            color: #71717a;
                            margin: 0;
                        }
                        .dark .kopdes-queue-foot {
                            color: #a1a1aa;
                        }
                        .kopdes-queue-arrow {
                            font-weight: 800;
                            color: #10b981;
                        }
                    </style>
                HTML)
            )
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([
                Dashboard::class,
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
