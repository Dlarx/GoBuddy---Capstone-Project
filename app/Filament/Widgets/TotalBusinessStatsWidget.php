<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Business;
use Illuminate\Support\Carbon;

class TotalBusinessStatsWidget extends BaseWidget
{
    protected static bool $isLazy = false;
    protected static bool $isStatic = true;
    protected static ?string $pollingInterval = null;

    protected $listeners = ['dateFilterUpdated' => 'updateFilters'];

    public $startDate;
    public $endDate;

    public function updateFilters($payload)
    {
        $this->startDate = $payload['start'] ?? null;
        $this->endDate = $payload['end'] ?? null;

        $this->dispatch('$refresh');
    }

    protected function getStats(): array
    {
        $query = Business::query();

        // Apply Date Range Filter
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay(),
            ]);
        }

        $totalBusinesses = $query->count();

        $todayBusinesses = Business::whereDate('created_at', Carbon::today())->count();

        return [
            Stat::make('Total Businesses', $totalBusinesses)
                ->description('Total businesses within selected period')
                ->color('primary')
                ->icon('heroicon-o-building-office'),

            Stat::make('New Today', $todayBusinesses)
                ->description('Businesses added today')
                ->color('success')
                ->icon('heroicon-o-plus'),
        ];
    }
}
