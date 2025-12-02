<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('pages.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $user->user_classification = $request->input('user_classification');

        $fullName = trim($request->input('first_name') . ' ' . $request->input('last_name'));

        $data = $request->only([
            'age',
            'gender',
            'address',
            'phone_number',
            'bio',
            'facebook_link',
            'instagram_link',
        ]);

        $data['name'] = $fullName;

        if ($request->hasFile('profile_photo_path')) {
            $data['profile_photo_path'] = $request->file('profile_photo_path')->store('profile_photos', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }
}
