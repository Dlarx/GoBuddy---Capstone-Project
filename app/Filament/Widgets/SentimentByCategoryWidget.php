<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Review;
use App\Models\Business;
use Carbon\Carbon;

class SentimentByCategoryWidget extends ChartWidget
{
    protected static ?string $heading = 'Sentiment Analysis';
    protected int|string|array $columnSpan = '1/2';

    public ?string $filter = 'category';

    // Global filter data
    public ?string $startDate = null;
    public ?string $endDate = null;

    protected $listeners = ['dateFilterUpdated' => 'updateFilters'];

    public function updateFilters($payload)
    {
        $this->startDate = $payload['start'] ?? null;
        $this->endDate = $payload['end'] ?? null;

        $this->dispatch('$refresh');
    }

    protected function getFilters(): ?array
    {
        $filters = ['category' => 'Overall by Category'];

        $businesses = Business::pluck('name', 'id')->toArray();
        foreach ($businesses as $id => $name) {
            $filters["business_{$id}"] = "Business: {$name}";
        }

        return $filters;
    }

    protected function getData(): array
    {
        // Use the updated filter range from global filter
        $startDate = $this->startDate ? Carbon::parse($this->startDate)->startOfDay() : null;
        $endDate = $this->endDate ? Carbon::parse($this->endDate)->endOfDay() : null;

        $dateFilter = function ($query) use ($startDate, $endDate) {
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        };

        // Overall by Category
        if ($this->filter === 'category') {
            $categories = Business::distinct()->pluck('category')->filter();

            if ($categories->isEmpty()) {
                return $this->noDataChart('No data available');
            }

            $positiveCounts = [];
            $neutralCounts = [];
            $negativeCounts = [];

            foreach ($categories as $category) {
                $businessIds = Business::where('category', $category)->pluck('id');

                $positive = Review::whereIn('business_id', $businessIds)
                    ->where('sentiment', 'positive')
                    ->when($startDate && $endDate, $dateFilter)
                    ->count();

                $neutral = Review::whereIn('business_id', $businessIds)
                    ->where('sentiment', 'neutral')
                    ->when($startDate && $endDate, $dateFilter)
                    ->count();

                $negative = Review::whereIn('business_id', $businessIds)
                    ->where('sentiment', 'negative')
                    ->when($startDate && $endDate, $dateFilter)
                    ->count();

                $positiveCounts[] = $positive;
                $neutralCounts[] = $neutral;
                $negativeCounts[] = $negative;
            }

            if (array_sum($positiveCounts) + array_sum($neutralCounts) + array_sum($negativeCounts) === 0) {
                return $this->noDataChart('No data available for this range');
            }

            return [
                'datasets' => [
                    ['label' => 'Positive', 'data' => $positiveCounts, 'backgroundColor' => '#22c55e'],
                    ['label' => 'Neutral', 'data' => $neutralCounts, 'backgroundColor' => '#eab308'],
                    ['label' => 'Negative', 'data' => $negativeCounts, 'backgroundColor' => '#ef4444'],
                ],
                'labels' => $categories,
            ];
        }

        // Business-specific
        if (str_starts_with($this->filter, 'business_')) {
            $businessId = (int) str_replace('business_', '', $this->filter);
            $business = Business::find($businessId);

            if (!$business) {
                return $this->noDataChart('Business not found');
            }

            $reviews = Review::where('business_id', $business->id)
                ->when($startDate && $endDate, $dateFilter)
                ->get();

            if ($reviews->isEmpty()) {
                return $this->noDataChart('No reviews for this business or date range');
            }

            $positive = $reviews->where('sentiment', 'positive')->count();
            $neutral = $reviews->where('sentiment', 'neutral')->count();
            $negative = $reviews->where('sentiment', 'negative')->count();

            return [
                'datasets' => [
                    [
                        'label' => "Sentiment for {$business->name}",
                        'data' => [$positive, $neutral, $negative],
                        'backgroundColor' => ['#22c55e', '#eab308', '#ef4444'],
                    ],
                ],
                'labels' => ['Positive', 'Neutral', 'Negative'],
            ];
        }

        return $this->noDataChart('Please select a category or business');
    }

    protected function noDataChart(string $message): array
    {
        return [
            'datasets' => [],
            'labels' => [],
            'options' => [
                'plugins' => [
                    'legend' => ['display' => false],
                    'title' => [
                        'display' => true,
                        'text' => $message,
                        'color' => '#9CA3AF',
                        'font' => ['size' => 14, 'weight' => 'normal'],
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'scales' => [
                'x' => ['stacked' => true],
                'y' => ['stacked' => true, 'beginAtZero' => true],
            ],
        ];
    }
}
