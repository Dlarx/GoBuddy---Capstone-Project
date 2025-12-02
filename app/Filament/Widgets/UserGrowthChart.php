<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\User;
use Carbon\Carbon;

class UserGrowthChart extends ChartWidget
{
    protected static ?string $heading = 'User Growth';
    protected int|string|array $columnSpan = 1;

    protected $listeners = ['dateFilterUpdated' => 'updateFilters'];

    public $startDate;
    public $endDate;
    
    public function updateFilters($payload)
    {
        $this->startDate = $payload['start'] ?? null;
        $this->endDate = $payload['end'] ?? null;

        $this->dispatch('$refresh');
    }

    protected function getData(): array
    {
        // Determine time range
        if ($this->startDate && $this->endDate) {
            $start = Carbon::parse($this->startDate)->startOfMonth();
            $end = Carbon::parse($this->endDate)->endOfMonth();
        } else {
            // Default: last 12 months
            $end = Carbon::now();
            $start = (clone $end)->subMonths(11)->startOfMonth();
        }

        // Generate monthly labels
        $months = collect();
        $cursor = $start->copy();
        while ($cursor <= $end) {
            $months->push($cursor->copy());
            $cursor->addMonth();
        }

        // Base query
        $query = User::query()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total')
            ->whereBetween('created_at', [$start->toDateString(), $end->endOfMonth()->toDateString()]);


        // Group by year & month
        $rows = $query->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(fn($r) => ["{$r->year}-{$r->month}" => (int) $r->total]);

        // Build chart data
        $labels = [];
        $data = [];
        foreach ($months as $m) {
            $key = $m->year . '-' . $m->month;
            $labels[] = $m->format('M Y');
            $data[] = $rows[$key] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Users',
                    'data' => $data,
                    'borderColor' => 'rgba(37,99,235,1)',
                    'backgroundColor' => 'rgba(37,99,235,0.1)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => 3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => ['display' => true, 'text' => 'Number of Users'],
                ],
                'x' => [
                    'title' => ['display' => true, 'text' => 'Month'],
                ],
            ],
        ];
    }
}
