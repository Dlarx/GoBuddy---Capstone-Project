<?php

namespace App\Filament\BusinessPanel\Widgets;

use App\Models\Business;
use App\Models\Review;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;
use Illuminate\Pagination\LengthAwarePaginator;

class ReviewListWidget extends Widget
{
    use WithPagination;

    protected static string $view = 'widgets.review-list';
    protected string $paginationTheme = 'tailwind';

    public function getReviews()
    {
        $businessIds = Business::where('owner_id', Auth::id())->pluck('id');
    
        if ($businessIds->isEmpty()) {
            return new LengthAwarePaginator([], 0, 5);
        }
    
        return Review::whereIn('business_id', $businessIds)
            ->with('user')
            ->latest()
            ->paginate(5);
    }
}
