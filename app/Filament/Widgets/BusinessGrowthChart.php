<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Business;
use Carbon\Carbon;

class BusinessGrowthChart extends ChartWidget
{
    protected static ?string $heading = 'Business Growth';
    protected static bool $isLazy = false;
    protected static bool $isStatic = true;

    // Listen for global filter updates
    protected $listeners = ['dateFilterUpdated' => 'updateFilters'];

    public $startDate;
    public $endDate;

    public function updateFilters($payload)
    {
        $this->startDate = $payload['start'] ?? null;
        $this->endDate = $payload['end'] ?? null;

        $this->dispatch('$refresh'); // Re-render chart
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        // Default range: current year
        $start = $this->startDate ? Carbon::parse($this->startDate) : now()->startOfYear();
        $end = $this->endDate ? Carbon::parse($this->endDate) : now()->endOfYear();

        // Determine grouping granularity
        $diffInDays = $start->diffInDays($end);
        if ($diffInDays <= 31) {
            $groupBy = 'day';
            $labelFormat = 'M d';
            $queryFormat = '%Y-%m-%d';
        } elseif ($diffInDays <= 180) {
            $groupBy = 'week';
            $labelFormat = '\W W';
            $queryFormat = '%x-%v';
        } else {
            $groupBy = 'month';
            $labelFormat = 'M Y';
            $queryFormat = '%Y-%m';
        }

        // Query with date and type filters
        $query = Business::query()
            ->when($this->startDate && $this->endDate, function ($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end]);
            });

        $data = $query
            ->selectRaw("DATE_FORMAT(created_at, '{$queryFormat}') as period, COUNT(*) as total")
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('total', 'period');

        // Labels
        $labels = collect($data->keys())->map(function ($period) use ($groupBy, $labelFormat) {
            switch ($groupBy) {
                case 'day':
                    return Carbon::parse($period)->format($labelFormat);
                case 'week':
                    [$year, $week] = explode('-', $period);
                    return "W{$week} {$year}";
                case 'month':
                    return Carbon::parse($period . '-01')->format($labelFormat);
            }
        })->toArray();

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => array_values($data->toArray()),
                    'borderColor' => '#800000',
                    'backgroundColor' => 'rgba(128, 0, 0, 0.3)',
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
        ];
    }
}
