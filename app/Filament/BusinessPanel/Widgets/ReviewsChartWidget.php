<?php

namespace App\Filament\BusinessPanel\Widgets;

use App\Models\Business;
use App\Models\Review;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class ReviewsChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Weekly Reviews Overview';

    protected function getData(): array
    {
        // Get all business IDs owned by the current business owner
        $businessIds = Business::where('owner_id', Auth::id())->pluck('id');

        if ($businessIds->isEmpty()) {
            return [
                'datasets' => [[ 'label' => 'Reviews', 'data' => [] ]],
                'labels' => [],
            ];
        }

        // Group reviews by week (using YEARWEEK to include year boundaries)
        $data = Review::whereIn('business_id', $businessIds)
            ->selectRaw('YEARWEEK(created_at, 1) as week, COUNT(*) as total')
            ->groupBy('week')
            ->orderBy('week')
            ->pluck('total', 'week');

        $labels = [];
        foreach ($data->keys() as $weekKey) {
            // Extract year and week number
            $year = substr($weekKey, 0, 4);
            $week = substr($weekKey, 4);

            // Get first day of the week for label
            $startOfWeek = date('M j', strtotime($year . 'W' . str_pad($week, 2, '0', STR_PAD_LEFT)));
            $labels[] = "Week $week ($startOfWeek)";
        }

        return [
            'datasets' => [
                [
                    'label' => 'Reviews',
                    'data' => $data->values(),
                    'backgroundColor' => 'rgba(99, 102, 241, 0.5)',
                    'borderColor' => 'rgba(99, 102, 241, 1)',
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
