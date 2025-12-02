<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use Illuminate\Support\Facades\Auth;

class UserActionController extends Controller
{
    public function toggleFavorite(Business $business)
    {
        $user = Auth::user();

        $isFavorite = $user->favorites()->where('business_id', $business->id)->exists();

        if ($isFavorite) {
            $user->favorites()->detach($business->id);
        } else {
            $user->favorites()->attach($business->id);
        }

        return response()->json([
            'favorited' => !$isFavorite,
        ]);
    }

    public function toggleVisited(Business $business)
    {
        $user = Auth::user();

        $isVisited = $user->visitedPlaces()->where('business_id', $business->id)->exists();

        if ($isVisited) {
            $user->visitedPlaces()->detach($business->id);
        } else {
            $user->visitedPlaces()->attach($business->id);
        }

        return response()->json([
            'visited' => !$isVisited,
        ]);
    }
}

