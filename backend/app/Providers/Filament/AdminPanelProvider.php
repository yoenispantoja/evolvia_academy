<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->brandName('Evolvia Academy')
            ->favicon(asset('favicon.ico'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.favicons'))
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.material-preview-assets'))
            ->renderHook(PanelsRenderHook::FOOTER, fn () => view('filament.footer'))
            ->brandLogo(fn () => view('filament.brand'))
            ->brandLogoHeight('3rem')
            ->maxContentWidth('full')
            ->sidebarWidth('16rem')
            ->font('Poppins', url: asset('assets/fonts/academy.css'), provider: LocalFontProvider::class)
            ->navigationGroups(['People & access', 'Learning design'])
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#5B2F91'),
                'success' => Color::hex('#15806D'),
                'info' => Color::hex('#3271B6'),
                'warning' => Color::hex('#B46B13'),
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
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
