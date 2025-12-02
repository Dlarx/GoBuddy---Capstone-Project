<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Filament\Widgets\{
    DateFilterWidget,
    TotalBusinessStatsWidget,
    TotalUserStatsWidget,
    BusinessGrowthChart,
    TopCategoryChart,
    TopFavoritesWidget,
    UserGrowthChart,
    AgeGroupChart,
    SentimentByCategoryWidget,
    DemographicsWidget
};


class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('GoBuddy Admin Dashboard')
            ->login()
            ->authGuard('admin')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->pages([
                \App\Filament\Resources\AdminPanelResource\Pages\Dashboard::class,
                \App\Filament\Pages\EditProfile::class,
            ])    
            ->widgets([
                DateFilterWidget::class,
                // Row 1
                TotalBusinessStatsWidget::class,
                
    
                // Row 2
                BusinessGrowthChart::class,
                TopFavoritesWidget::class,
                TopCategoryChart::class,
                SentimentByCategoryWidget::class,
                
    
                // Row 3
                
                TotalUserStatsWidget::class,
                // Row 4
                DemographicsWidget::class,
                UserGrowthChart::class,
                AgeGroupChart::class,
            
                // Default Filament widgets
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])            

            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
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
