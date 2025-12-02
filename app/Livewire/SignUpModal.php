<?php

namespace App\Livewire;

use Livewire\Component;

class SignUpModal extends Component
{
    public $showSignUpModal = false;
    public $showSignInModal = false;
    public $showUserSignUp = false;
    public $showBusinessSignUpModal = false;

    protected $listeners = [
        'openSignUpModal' => 'showModal',
        'closeSignUpModal' => 'hideModal',
    ];

    public function showModal()
    {
        $this->showSignUpModal = true;
    }

    public function hideModal()
    {
        $this->showSignUpModal = false;
    }

    public function openSignIn()
    {
        $this->dispatch('closeSignUpModal');
        $this->dispatch('openSignInModal');
    }    

    public function openUserSignUp()
    {
        $this->dispatch('closeSignUpModal');
        $this->dispatch('openUserSignUpModal');
    }

    public function openBusinessSignUp()
    {
        $this->dispatch('closeSignUpModal');
        $this->dispatch('openBusinessSignUpModal');
    }

    public function render()
    {
        return view('livewire.sign-up-modal');
    }
}
