<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Widgets\{
    TotalUserStatsWidget,
    UserGrowthChart,
    AgeGroupChart,
};

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            TotalUserStatsWidget::class,
            UserGrowthChart::class,
            AgeGroupChart::class,
        ];
    }
}
