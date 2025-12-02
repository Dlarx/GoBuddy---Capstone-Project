<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use Illuminate\Support\Carbon;

class TotalUserStatsWidget extends BaseWidget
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
        $query = User::query();

        // Apply Date Range Filter if set
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($this->startDate)->startOfDay(),
                Carbon::parse($this->endDate)->endOfDay(),
            ]);
        }

        $totalUsers = $query->count();

        // Count users registered today
        $todayUsers = User::whereDate('created_at', Carbon::today())->count();

        return [
            Stat::make('Total Users', $totalUsers)
                ->description('Total registered users within selected period')
                ->color('primary')
                ->icon('heroicon-o-users'),

            Stat::make('New Today', $todayUsers)
                ->description('Users registered today')
                ->color('success')
                ->icon('heroicon-o-user-plus'),
        ];
    }
}
