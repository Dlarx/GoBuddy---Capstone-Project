<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Business;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TopCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Most Common Business Categories';
    protected int | string | array $columnSpan = 1;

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

    protected function getData(): array
    {
        $query = Business::query();

        // Apply date range filter if set
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        }

        // Group by category
        $categories = $query->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Handle empty result gracefully
        if ($categories->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'No Data',
                        'data' => [1],
                        'backgroundColor' => ['#E5E7EB'],
                    ],
                ],
                'labels' => ['No data available'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Category Count',
                    'data' => $categories->pluck('total'),
                    'backgroundColor' => [
                        '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#6366F1',
                    ],
                ],
            ],
            'labels' => $categories->pluck('category'),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
