<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Business;
use Illuminate\Support\Facades\DB;

class DemographicsWidget extends Widget
{
    protected static string $view = 'filament.widgets.demographics-widget';

    // selected business and action
    public ?int $businessId = null;
    public string $action = 'favorites'; // 'favorites' or 'visited'

    // chart data prepared for the view
    public array $ageLabels = [];
    public array $ageData = [];
    public array $genderLabels = [];
    public array $genderData = [];

    // list of businesses for the select (exposed to the view)
    public $businesses;

    public function mount(): void
    {
        // populate businesses
        $this->businesses = Business::orderBy('name')->get();

        // default: select first business if exists
        $first = $this->businesses->first();
        $this->businessId = $first?->id;
        $this->rebuildData();
    }

    // Livewire hook when the selected business changes
    public function updatedBusinessId()
    {
        $this->rebuildData();
    }

    // Livewire hook when the action changes
    public function updatedAction()
    {
        $this->rebuildData();
    }

    protected function pivotTableName(): string
    {
        return $this->action === 'visited' ? 'visited_places' : 'favorites';
    }

    protected function rebuildData(): void
    {
        // init arrays
        $this->ageLabels = ['Under 18','18-24','25-34','35-44','45+','Unknown'];
        $this->ageData = array_fill(0, count($this->ageLabels), 0);
        $this->genderLabels = [];
        $this->genderData = [];

        if (! $this->businessId) {
            return;
        }

        $pivot = $this->pivotTableName();

        // Age distribution aggregated via SQL
        $ageRows = DB::table($pivot)
            ->join('users', 'users.id', '=', "$pivot.user_id")
            ->selectRaw("
                CASE
                    WHEN users.age IS NULL THEN 'Unknown'
                    WHEN users.age < 18 THEN 'Under 18'
                    WHEN users.age BETWEEN 18 AND 24 THEN '18-24'
                    WHEN users.age BETWEEN 25 AND 34 THEN '25-34'
                    WHEN users.age BETWEEN 35 AND 44 THEN '35-44'
                    ELSE '45+'
                END AS age_range,
                COUNT(*) AS total
            ")
            ->where("$pivot.business_id", $this->businessId)
            ->groupBy('age_range')
            ->get();

        $ageMap = collect($ageRows)->mapWithKeys(fn($r) => [$r->age_range => (int)$r->total])->toArray();

        foreach ($this->ageLabels as $i => $label) {
            $this->ageData[$i] = $ageMap[$label] ?? 0;
        }

        // Gender distribution
        $genderRows = DB::table($pivot)
            ->join('users', 'users.id', '=', "$pivot.user_id")
            ->selectRaw("COALESCE(NULLIF(users.gender, ''), 'Unknown') as gender, COUNT(*) as total")
            ->where("$pivot.business_id", $this->businessId)
            ->groupBy('gender')
            ->get();

        $this->genderLabels = $genderRows->pluck('gender')->toArray();
        $this->genderData = $genderRows->pluck('total')->map(fn($v) => (int)$v)->toArray();
    }

    public function refreshCharts(): void
    {
        $this->rebuildData();
    }
}
