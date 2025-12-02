<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\User;
use Carbon\Carbon;

class AgeGroupChart extends ChartWidget
{
    protected static ?string $heading = 'Age Groups';
    protected int|string|array $columnSpan = 1;

    protected function getType(): string
    {
        return 'bar';
    }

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
        // Define age groups
        $groups = [
            'Under 18' => [0, 17],
            '18–24'    => [18, 24],
            '25–34'    => [25, 34],
            '35–44'    => [35, 44],
            '45+'      => [45, 200],
        ];

        $labels = [];
        $data = [];

        foreach ($groups as $label => [$min, $max]) {
            $query = User::query()
                ->whereBetween('age', [$min, $max]);

            // Apply date range filter if selected
            if ($this->startDate && $this->endDate) {
                $query->whereBetween('created_at', [
                    Carbon::parse($this->startDate)->startOfDay(),
                    Carbon::parse($this->endDate)->endOfDay(),
                ]);
            }

            $count = $query->count();
            $labels[] = $label;
            $data[] = $count;
        }

        // Handle no data gracefully
        if (array_sum($data) === 0) {
            return [
                'datasets' => [
                    [
                        'label' => 'No data available',
                        'data' => [1],
                        'backgroundColor' => ['#E5E7EB'],
                    ],
                ],
                'labels' => ['No results'],
            ];
        }

        // Return chart data
        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => $data,
                    'backgroundColor' => '#3B82F6',
                ],
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'title' => ['display' => true, 'text' => 'User Count'],
                ],
                'x' => [
                    'title' => ['display' => true, 'text' => 'Age Group'],
                ],
            ],
        ];
    }
}
