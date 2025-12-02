<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Business;
use Carbon\Carbon;

class TopFavoritesWidget extends Widget
{
    protected static string $view = 'widgets.top-favorites-widget';

    protected static bool $isLazy = false;
    protected static bool $isStatic = true;
    protected static ?string $pollingInterval = null;

    // Listen for global date filter updates
    protected $listeners = ['dateFilterUpdated' => 'updateFilters'];

    public $startDate;
    public $endDate;

    public function updateFilters($payload)
    {
        $this->startDate = $payload['start'] ?? null;
        $this->endDate = $payload['end'] ?? null;

        // Refresh this widget after updating filters
        $this->dispatch('$refresh');
    }

    public function topBusinesses()
    {
        $query = Business::query();

        if ($this->startDate && $this->endDate) {
            $query->whereHas('favoritedBy', function ($q) {
                $q->whereBetween('favorites.created_at', [
                    Carbon::parse($this->startDate)->startOfDay(),
                    Carbon::parse($this->endDate)->endOfDay(),
                ]);
            });
        }

        return $query->withCount('favoritedBy')
            ->orderByDesc('favorited_by_count')
            ->limit(6)
            ->get();
    }

    public function mostVisitedPlaces()
    {
        $query = Business::query();

        if ($this->startDate && $this->endDate) {
            $query->whereHas('visitedBy', function ($q) {
                $q->whereBetween('visited_places.created_at', [
                    Carbon::parse($this->startDate)->startOfDay(),
                    Carbon::parse($this->endDate)->endOfDay(),
                ]);
            });
        }

        return $query->withCount('visitedBy as visits_count')
            ->orderByDesc('visits_count')
            ->limit(5)
            ->get();
    }
}
