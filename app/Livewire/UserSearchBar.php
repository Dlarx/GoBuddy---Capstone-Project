<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class UserSearchBar extends Component
{
    public $search = "";

    public function render()
    {
        $results = [];
    
        if (strlen($this->search) >= 1) {
            $results = User::where('role', 'user')
                ->where('id', '!=', Auth::id())
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('user_classification', 'like', '%' . $this->search . '%')
                        ->orWhere('personality', 'like', '%' . $this->search . '%');
                })
                ->limit(7)
                ->get();
        }
    
        return view('livewire.user-search-bar', [
            'users' => $results,
        ]);
    }
}
