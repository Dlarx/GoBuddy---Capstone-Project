<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Notifications\PasswordResetOtp;

class ForgotPasswordModal extends Component
{
    public $show = false;
    public $resetEmail = '';
    public $otp = '';
    public $newPassword = '';
    public $newPassword_confirmation = '';
    public $step = 1; // 1=email input, 2=OTP verify, 3=reset password

    protected $listeners = ['showForgotPasswordModal' => 'showWithEmail'];

    public function showWithEmail($email)
    {
        $this->reset(['otp', 'newPassword', 'newPassword_confirmation', 'step']);
        $this->resetEmail = $email;
        $this->show = true;
    }

    public function hide()
    {
        $this->show = false;
    }

    public function openSignIn()
    {
        $this->show = false;
        $this->dispatch('openSignInModal');
    }

    // Step 1: Send OTP
    public function sendOtp()
    {
        $this->validate([
            'resetEmail' => 'required|email|exists:users,email',
        ]);

        $otp = rand(100000, 999999);

        session([
            'otp_email' => $this->resetEmail,
            'otp_code' => $otp,
            'otp_created_at' => now(),
        ]);

        $user = User::where('email', $this->resetEmail)->first();
        $user->notify(new PasswordResetOtp($otp));

        session()->flash('message', 'OTP sent to your email.');
        $this->step = 2;
    }

    // Step 2: Verify OTP
    public function verifyOtp()
    {
        $this->validate(['otp' => 'required|numeric']);

        $storedOtp = session('otp_code');
        $email = session('otp_email');

        if (!$storedOtp || !$email) {
            $this->addError('otp', 'No OTP found. Please request a new code.');
            return;
        }

        $createdAt = session('otp_created_at');
        if ($createdAt && now()->diffInMinutes($createdAt) > 15) {
            session()->forget(['otp_code', 'otp_email', 'otp_created_at']);
            $this->addError('otp', 'OTP expired. Please request a new one.');
            $this->step = 1;
            return;
        }

        if ((string)$this->otp === (string)$storedOtp) {
            session(['otp_verified' => true]);
            $this->step = 3;
            session()->flash('message', 'OTP verified. Please set your new password.');
        } else {
            $this->addError('otp', 'Invalid OTP. Please try again.');
        }
    }

    // Step 3: Reset password
    public function resetPassword()
    {
        $this->validate([
            'newPassword' => 'required|min:6|confirmed',
        ], [
            'newPassword.confirmed' => 'Password confirmation does not match.',
        ]);

        if (! session('otp_verified')) {
            $this->addError('newPassword', 'OTP verification required.');
            return;
        }

        $email = session('otp_email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->addError('newPassword', 'User not found.');
            return;
        }

        $user->update(['password' => Hash::make($this->newPassword)]);

        session()->forget(['otp_code', 'otp_email', 'otp_created_at', 'otp_verified']);

        session()->flash('message', 'Password successfully reset! You can now sign in.');
        $this->step = 1;
        $this->show = false;
    }

    public function render()
    {
        return view('livewire.forgot-password-modal');
    }
}
