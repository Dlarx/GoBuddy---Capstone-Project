<?php

namespace App\Filament\Resources\AdminPanelResource\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\DateFilterWidget;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
}
