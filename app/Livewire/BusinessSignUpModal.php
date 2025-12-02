<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class BusinessSignUpModal extends Component
{
    public $showBusinessSignUpModal = false;
    public $business_email;
    public $business_password;
    public $business_cpassword;

    protected $listeners = [
        'openBusinessSignUpModal' => 'showModal',
        'closeBusinessSignUpModal' => 'hideModal',
    ];

    public function showModal()
    {
        $this->showBusinessSignUpModal = true;
    }

    public function hideModal()
    {
        $this->resetValidation();
        $this->reset([
            'business_email',
            'business_password',
            'business_cpassword',
        ]);
        $this->showBusinessSignUpModal = false;
    }

    public function openSignIn()
    {
        $this->hideModal();
        $this->dispatch('openSignInModal');
    }

    public function submitNext()
    {
        $this->validate([
            'business_email' => 'required|email',
            'business_password' => 'required|min:8',
            'business_cpassword' => 'required|same:business_password',
        ]);

        //Roles
        $user = User::create([
            'name' => explode('@', $this->business_email)[0],
            'email' => $this->business_email,
            'password' => Hash::make($this->business_password),
            'role' => 'business',
        ]);
        Auth::login($user);

        return Redirect::to(route('businessInfo'));
        $this->hideModal();
        $this->reset();
    }

    public function render()
    {
        return view('livewire.business-sign-up-modal');
    }
}

