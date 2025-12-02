<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountSettings extends Component
{
    public bool $confirming = false;

    public function confirmDelete()
    {
        $this->confirming = true;
    }

    public function deleteAccount()
    {
        $user = Auth::user();

        // Optional: delete related data
        DB::transaction(function () use ($user) {
            // $user->posts()->delete(); // example
            $user->delete();
        });

        Auth::logout();

        return redirect()->route('home')->with('message', 'Your account has been deleted.');
    }

    public function openChangePassword()
    {
        $this->dispatch('openChangePassword');
    }


    public function render()
    {
        return view('livewire.account-settings');
    }
}

