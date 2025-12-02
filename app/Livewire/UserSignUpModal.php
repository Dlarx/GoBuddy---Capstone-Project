<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSignUpModal extends Component
{
    public bool $showUserSignUpModal = false;

    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $password = '';
    public string $cpassword = '';
    public string $age = '';
    public string $address = '';
    public string $gender = '';

    protected $listeners = [
        'openUserSignUpModal' => 'showModal',
        'closeUserSignUpModal' => 'hideModal',
    ];

    public function showModal()
    {
        $this->showUserSignUpModal = true;
    }

    public function hideModal()
    {
        $this->showUserSignUpModal = false;
    }

    public function openSignIn()
    {
        $this->dispatch('closeUserSignUpModal');
        $this->dispatch('openSignInModal');
    }

    public function submitCreate()
    {
        $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|same:cpassword',
            'age'        => 'required|integer|min:10|max:100',
            'address'    => 'required|string|max:255',
            'gender'     => 'required|in:Male,Female,Other',
        ]);

        User::create([
            'name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'user',
            'age' => $this->age,
            'address' => $this->address,
            'gender' => $this->gender,
        ]);

        $this->reset(['first_name', 'last_name', 'email', 'password', 'cpassword', 'age', 'address', 'gender']);
        $this->dispatch('closeUserSignUpModal');
        $this->dispatch('openSignInModal');
    }

    public function render()
    {
        return view('livewire.user-sign-up-modal');
    }
}
