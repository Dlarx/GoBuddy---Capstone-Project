<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SignInModal extends Component
{
    public string $email = '';
    public string $password = '';
    public string $loginError = '';
    public bool $showSignInModal = false;
    public bool $showSignUpModal = false;

    protected $listeners = [
        'openSignInModal' => 'showModal',
        'closeSignInModal' => 'hideModal',
    ];

    public function showModal()
    {
        $this->showSignInModal = true;
    }

    public function hideModal()
    {
        $this->showSignInModal = false;
        $this->loginError = '';
        $this->password = '';
    }

    public function openSignUp()
    {
        $this->dispatch('closeSignInModal');
        $this->dispatch('openSignUpModal');
    }

    public function openForgotPassword()
    {
        $this->dispatch('closeSignInModal');
        $this->dispatch('showForgotPasswordModal', email: $this->email);
    }    

    public function submitLogin()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
    ]);

    if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
        $user = Auth::user();

        // Role-based redirection
        switch ($user->role) {
            case 'admin':
                return redirect()->intended('/admin'); // Filament admin panel
            case 'business':
                return redirect()->intended('/business'); // Filament business panel
            case 'user':
                return redirect()->route('user.dashboard'); // Blade-based user dashboard
            default:
                Auth::logout();
                $this->loginError = 'Unauthorized role.';
                return;
        }        
    } else {
        $this->addError('email', 'Email and password do not match.');
        $this->password = '';

    }
    
}

    public function render()
    {
        return view('livewire.sign-in-modal', [
            'debug' => true
        ]);
    }
}

