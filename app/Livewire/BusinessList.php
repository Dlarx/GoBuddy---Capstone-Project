<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Business;

class BusinessList extends Component
{
    public $category;

    public function render()
    {
        $businesses = Business::query()
            ->where('category', ucfirst($this->category))
            ->where('approval_status', 'approved')
            ->where('is_visible', true)
            ->get();

        return view('livewire.business-list', [
            'businesses' => $businesses
        ]);
    }
}
