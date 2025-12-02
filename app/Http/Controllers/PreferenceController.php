<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreferenceController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $user->update([
            'budget_range' => json_encode($request->input('budget_range', [])),
            'accommodation' => json_encode($request->input('accommodation', [])),
            'restaurant_preferences' => json_encode($request->input('restaurant_preferences', [])),
            'personality' => json_encode($request->personality),
            'activity_preferences' => json_encode($request->activity_preferences),
            'church_visits' => $request->input('church_visits') === '1',
        ]);

        return back()->with('success', 'Preferences saved successfully.');
    }

}
