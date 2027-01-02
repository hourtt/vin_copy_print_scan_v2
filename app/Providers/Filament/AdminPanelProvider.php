<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\EditProfile;
use App\Http\Middleware\SetLocale;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use Illuminate\View\Middleware\ShareErrorsFromSession;
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('vin_admin_print_scan_dashboard')
            ->plugin(SpatieTranslatablePlugin::make()->defaultLocales(array_keys(config('app.locales'))))
            ->renderHook(PanelsRenderHook::TOPBAR_START, fn () => view('partials.filament-language-switch'))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn () => view('partials.filament-language-switch'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('partials.language-assets'))
            // Share the storefront preference before Filament loads its own theme assets.
            ->renderHook(PanelsRenderHook::HEAD_START, fn () => view('partials.filament-theme-head'))
            // Load Noir as an override theme, not as a replacement for Filament's default theme.
            ->renderHook(PanelsRenderHook::STYLES_AFTER, fn() => view('partials.filament-theme-styles'))
            ->login()
            ->passwordReset()
            ->profile(EditProfile::class, isSimple: false)
            ->breadcrumbs(false)
            ->brandLogo(asset('images/logo-horizontal-layout.webp'))
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                SetLocale::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
