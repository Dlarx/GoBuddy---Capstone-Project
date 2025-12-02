<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // redirect by role
            if (Auth::user()->role === 'admin') {
                return redirect('/admin');
            }

            if (Auth::user()->role === 'business') {
                return redirect()->intended('/business');
            }

            return redirect()->route('user.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function signUpOption()
    {
        return view('auth.sign-up-option');
    }

    public function businessAccount()
    {
        return view('auth.business-account');
    }

    public function userAccount()
    {
        return view ('auth.user-account');
    }
}
