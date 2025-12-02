<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    //  USER SIGN IN 
    public function redirectToGoogle()
    {
        config(['services.google.redirect' => env('GOOGLE_REDIRECT_URI')]);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            config(['services.google.redirect' => env('GOOGLE_REDIRECT_URI')]);
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                return redirect('/')
                    ->with('error', 'This Google account is not registered yet. Please sign up first.');
            }

            Auth::login($user);
            return redirect()->route('home');
        } catch (\Exception $e) {
            return redirect('/')
                ->with('error', 'Google login failed. Please try again.');
        }
    }

    //  USER SIGN UP 
    public function redirectToGoogleSignUp()
    {
        config(['services.google.redirect' => env('GOOGLE_SIGNUP_REDIRECT_URI')]);
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleSignUpCallback()
    {
        try {
            config(['services.google.redirect' => env('GOOGLE_SIGNUP_REDIRECT_URI')]);
            $googleUser = Socialite::driver('google')->user();

            $existingUser = User::where('email', $googleUser->getEmail())->first();

            if ($existingUser) {
                return redirect('/')
                    ->with('error', 'This Google account is already registered. Please sign in instead.');
            }

            $newUser = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => bcrypt(Str::random(16)),
                'role' => 'user', // optional if you have a column for role
            ]);

            Auth::login($newUser);
            return redirect()->route('home')
                ->with('success', 'Signed up successfully with Google!');
        } catch (\Exception $e) {
            return redirect('/')
                ->with('error', 'Google sign-up failed. Please try again.');
        }
    }
}
