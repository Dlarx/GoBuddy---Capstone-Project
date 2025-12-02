<?php

namespace App\Filament\Resources\BusinessResource\Pages;

use App\Filament\Resources\BusinessResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Widgets\{
    TotalBusinessStatsWidget,
    BusinessGrowthChart,
    TopCategoryChart,
    TopFavoritesWidget,
};

class ListBusinesses extends ListRecords
{
    protected static string $resource = BusinessResource::class;

    protected function  getHeaderWidgets(): array
    {
        return[
            TotalBusinessStatsWidget::class,
            BusinessGrowthChart::class,
            TopFavoritesWidget::class,
            TopCategoryChart::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
