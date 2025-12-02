<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class DateFilterWidget extends Widget
{
    protected static string $view = 'filament.widgets.date-filter-widget';
    protected int|string|array $columnSpan = 'full';

    public $startDate;
    public $endDate;

    public function applyFilter()
    {
        $this->dispatch('dateFilterUpdated', [
            'start' => $this->startDate,
            'end' => $this->endDate,
        ]);
    }
}
