<?php

namespace App\Livewire;

use App\Models\Business;
use Livewire\Component;

class Searchbar extends Component
{
    public $search = "";

    public function render()
    {
        $results = [];

        if (strlen($this->search) >= 1) {
            $results = Business::where('name', 'like', '%' . $this->search . '%')
                ->orWhere('category', 'like', '%' . $this->search . '%')
                ->limit(7)
                ->get();
        }

        return view('livewire.searchbar', [
            'businesses' => $results,
        ]);
    }
}
