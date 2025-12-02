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
use Filament\Notifications\Notification;

class BusinessPanelPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('business')
            ->path('business')
            ->brandName('GoBuddy Business Dashboard')
            ->favicon(asset('favicon.ico'))
            ->colors([
                'primary' => '#800000',
            ])
            
            // Business-specific widgets
            ->widgets([
                \App\Filament\BusinessPanel\Widgets\ReviewStatsWidget::class,
                \App\Filament\BusinessPanel\Widgets\ReviewListWidget::class,
                \App\Filament\BusinessPanel\Widgets\SentimentAnalysisWidget::class,
                \App\Filament\BusinessPanel\Widgets\ReviewsChartWidget::class,
            ])

            // Notification Bell in Business Panel
            

            // Auto-discover Business Panel files
            ->discoverResources(in: app_path('Filament/BusinessPanel/Resources'), for: 'App\\Filament\\BusinessPanel\\Resources')
            ->discoverPages(in: app_path('Filament/BusinessPanel/Pages'), for: 'App\\Filament\\BusinessPanel\\Pages')
            ->discoverWidgets(in: app_path('Filament/BusinessPanel/Widgets'), for: 'App\\Filament\\BusinessPanel\\Widgets')

            // Default Filament Dashboard Page
            ->pages([
                Pages\Dashboard::class,
            ])

            // Middleware stack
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

            // Auth middleware for business users only
            ->authMiddleware([
                Authenticate::class,
                'role:business',
            ]);
    }
}
