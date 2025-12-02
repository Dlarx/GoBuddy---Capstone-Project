<?php

namespace App\Livewire;

use Livewire\Component;

class Navbar extends Component
{
    public $mobileMenuOpen = false;

    public function toggleMenu()
    {
        $this->mobileMenuOpen = !$this->mobileMenuOpen;
    }

    public function openSignIn()
    {
        $this->dispatch('openSignInModal');
    }

    public function openSignUp()
    {
        $this->dispatch('openSignUpModal');
    }

    public function render()
    {
        return view('livewire.navbar');
    }
}
