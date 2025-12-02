<?php

namespace App\Filament\BusinessPanel\Widgets;

use App\Models\Business;
use App\Models\Review;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ReviewStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        //  Get all business IDs owned by the current user
        $businessIds = Business::where('owner_id', Auth::id())->pluck('id');

        //  Compute aggregated stats across all businesses
        $averageRating = 0;
        $totalReviews = 0;

        if ($businessIds->isNotEmpty()) {
            $averageRating = round(Review::whereIn('business_id', $businessIds)->avg('rating') ?? 0, 2);
            $totalReviews = Review::whereIn('business_id', $businessIds)->count();
        }

        return [
            Stat::make('Average Rating', $averageRating)
                ->description('Across all your businesses')
                ->color('success')
                ->icon('heroicon-o-star'),

            Stat::make('Total Reviews', $totalReviews)
                ->description('All customer feedbacks combined')
                ->color('info')
                ->icon('heroicon-o-chat-bubble-left-right'),
        ];
    }

    protected function getColumns(): int
    {
        return 2;
    }
}
