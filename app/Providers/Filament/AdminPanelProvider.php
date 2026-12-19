<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use WatheqAlshowaiter\FilamentStickyTableHeader\StickyTableHeaderPlugin;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
// use Fruitcake\LaravelDebugbar\Facades\Debugbar;
// use Fruitcake\LaravelDebugbar\Middleware\DebugbarEnabled;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Ssjowowo\FilamentReportSuite\FilamentReportSuitePlugin;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn() => view('components.scripts.tinymce')
        );
        FilamentView::registerRenderHook(
            PanelsRenderHook::BODY_END,
            fn() => view('components.scripts.he')
        );
    }

    public function panel(Panel $panel): Panel
    {
        // Debugbar::enable();
        return $panel
            ->default()
            ->domain(config('app.url'))
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->passwordResetRoutePrefix('password-reset')
            ->passwordReset()
            ->profile()
            ->colors([
                'primary' => Color::Amber,
                'danger' => Color::Red,
                'warning' => Color::Yellow,
                'success' => Color::Emerald,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverResources(in: app_path('/vendor/ssjowowo/filament-report-suite/src/Filament/Resources'), for: 'Ssjowowo\FilamentReportSuite\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
            ->pages([
                //
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->brandLogo(asset('/images/icons/logo.png'))
            ->brandLogoHeight('40px')
            ->sidebarCollapsibleOnDesktop(true)
            ->maxContentWidth(Width::Full)
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Références')
                    ->collapsed(true),
                NavigationGroup::make()
                    ->label('Planning')
                    ->collapsed(true),
                NavigationGroup::make()
                    ->label('Site')
                    ->collapsed(true),
                NavigationGroup::make()
                    ->label('Administration')
                    ->collapsed(true),
            ])
            ->plugins([
                StickyTableHeaderPlugin::make(),
                FilamentReportSuitePlugin::make()
                    ->navigationGroup('Administration')
                    ->dashboards(false)
                    ->schedules(false),
            ]);
    }
}
