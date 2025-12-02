<?php

namespace App\Filament\BusinessPanel\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Review;
use App\Models\Business;
use Illuminate\Support\Facades\Auth;

class SentimentAnalysisWidget extends ChartWidget
{
    protected static ?string $heading = 'Sentiment by Business';

    protected function getData(): array
    {
        $ownerId = Auth::id();

        // Get all businesses owned by the user
        $businesses = Business::where('owner_id', $ownerId)->get(['id', 'name']);

        // Fallback if no business
        if ($businesses->isEmpty()) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $labels = [];
        $positiveData = [];
        $neutralData = [];
        $negativeData = [];

        // Loop each business to get sentiment counts
        foreach ($businesses as $business) {
            $labels[] = $business->name;

            $positiveData[] = Review::where('business_id', $business->id)
                ->where('sentiment', 'positive')
                ->count();

            $neutralData[] = Review::where('business_id', $business->id)
                ->where('sentiment', 'neutral')
                ->count();

            $negativeData[] = Review::where('business_id', $business->id)
                ->where('sentiment', 'negative')
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Positive',
                    'data' => $positiveData,
                    'backgroundColor' => '#22c55e', // green
                ],
                [
                    'label' => 'Neutral',
                    'data' => $neutralData,
                    'backgroundColor' => '#eab308', // yellow
                ],
                [
                    'label' => 'Negative',
                    'data' => $negativeData,
                    'backgroundColor' => '#ef4444', // red
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'stacked' => true,
                ],
                'y' => [
                    'stacked' => true,
                    'beginAtZero' => true,
                    'title' => [
                        'display' => true,
                        'text' => 'Number of Reviews',
                    ],
                ],
            ],
        ];
    }
}
