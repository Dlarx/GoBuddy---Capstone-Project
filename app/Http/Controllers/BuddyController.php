<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BuddyController extends Controller
{
    public function index(Request $request)
    {
        $authUser = Auth::user();
    
        $query = User::query()
            ->where('role', 'user')
            ->where('id', '!=', $authUser->id);
    
        // Gender
        if ($request->has('gender')) {
            $query->whereIn('gender', $request->gender);
        }
    
        // Age
        if ($request->has('age')) {
            $query->where(function ($q) use ($request) {
                foreach ($request->age as $range) {
                    [$min, $max] = explode('-', $range);
                    $q->orWhereBetween('age', [(int) $min, (int) $max]);
                }
            });
        }
    
        // Tourist Type
        if ($request->has('type')) {
            $query->whereIn('user_classification', $request->type);
        }
    
        // Fetch all users first
        $users = $query->get();
    
        // Only apply deeper matching filters if there are any preference filters
        if ($request->filled('restaurant_preferences') || $request->filled('activity_preferences') || $request->filled('personality')) {
            $users = $users->filter(function ($user) use ($request) {
                $matchCount = 0;
    
                $overlap = function ($userArray, $filterArray) {
                    $userArray = json_decode($userArray ?? '[]', true);
                    return count(array_intersect($userArray, $filterArray));
                };
    
                if ($request->filled('restaurant_preferences')) {
                    $matchCount += $overlap($user->restaurant_preferences, $request->restaurant_preferences);
                }
    
                if ($request->filled('activity_preferences')) {
                    $matchCount += $overlap($user->activity_preferences, $request->activity_preferences);
                }
    
                if ($request->filled('personality')) {
                    $matchCount += $overlap($user->personality, $request->personality);
                }
    
                // Show users who match at least one selected preference
                return $matchCount >= 1;
            });
        }
    
        // Suggested users
        $budget = json_decode($authUser->budget_range ?? '[]', true);
        $accommodation = json_decode($authUser->accommodation ?? '[]', true);
        $restaurant = json_decode($authUser->restaurant_preferences ?? '[]', true);
        $church = $authUser->church_visits;
    
        $suggestedUsers = User::where('role', 'user')
            ->where('id', '!=', $authUser->id)
            ->get()
            ->filter(function ($user) use ($budget, $accommodation, $restaurant, $church) {
                $matches = 0;
            
                if (count(array_intersect(json_decode($user->budget_range ?? '[]', true), $budget))) {
                    $matches++;
                }
                if (count(array_intersect(json_decode($user->accommodation ?? '[]', true), $accommodation))) {
                    $matches++;
                }
                if (count(array_intersect(json_decode($user->restaurant_preferences ?? '[]', true), $restaurant))) {
                    $matches++;
                }
                if ($user->church_visits == $church) {
                    $matches++;
                }
    
                return $matches >= 2;
            })
            ->take(5);
    
        // Decode JSON for display
        $users = $users->map(function ($user) {
            $user->budget_range = json_decode($user->budget_range, true) ?? [];
            $user->accommodation = json_decode($user->accommodation, true) ?? [];
            $user->restaurant_preferences = json_decode($user->restaurant_preferences, true) ?? [];
            $user->activity_preferences = json_decode($user->activity_preferences, true) ?? [];
            $user->personality = json_decode($user->personality, true) ?? [];
            return $user;
        });
    
        return view('pages.buddy', compact('users', 'suggestedUsers'));
    }

    public function buddy(Request $request)
    {
        $query = User::where('is_visible', true)
            ->where('role', 'user');
    
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('user_classification', 'like', '%' . $request->search . '%')
                  ->orWhere('personality', 'like', '%' . $request->search . '%');
            });
        }
    
        $users = $query->get();
    
        return view('pages.buddy', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.user-profile', compact('user'));
    }
}    