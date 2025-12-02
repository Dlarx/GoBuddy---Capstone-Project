<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Itinerary;
use Illuminate\Support\Facades\Auth;

class ItineraryManager extends Component
{
    public $showModal = false;
    public $name = '';

    public function create()
    {
        $this->validate(['name' => 'required|string|max:255']);

        Itinerary::create([
            'user_id' => Auth::id(),
            'name' => $this->name,
        ]);

        $this->reset(['name', 'showModal']);
    }

    public function render()
    {
        $itineraries = Itinerary::where('user_id', Auth::id())->latest()->get();
        return view('livewire.itinerary-manager', compact('itineraries'));
    }
}

