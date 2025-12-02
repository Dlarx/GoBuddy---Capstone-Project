<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordModal extends Component
{
    public $show = false;
    public $currentPassword;
    public $newPassword;
    public $confirmPassword;
    public $message = '';

    protected $listeners = ['openChangePassword' => 'show'];

    public function show()
    {
        $this->reset(['currentPassword', 'newPassword', 'confirmPassword', 'message']);
        $this->show = true;
    }

    public function hide()
    {
        $this->show = false;
    }

    public function updatePassword()
    {
        $this->validate([
            'currentPassword' => 'required',
            'newPassword' => 'required|min:6',
            'confirmPassword' => 'required|same:newPassword',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Your current password is incorrect.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        $this->message = 'Password changed successfully!';
        $this->reset(['currentPassword', 'newPassword', 'confirmPassword']);
    }

    public function render()
    {
        return view('livewire.change-password-modal');
    }
}
