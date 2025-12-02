<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function home()
    {
        $mostRated = Business::whereHas('reviews')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('is_visible', true)
            ->orderByDesc('reviews_avg_rating')
            ->take(10)
            ->get();

        $mostFavorited = Business::whereHas('favoritedBy')
            ->withCount('favoritedBy')
            ->where('is_visible', true)
            ->orderByDesc('favorited_by_count')
            ->take(10)
            ->get();

        $mostVisited = Business::whereHas('visitedBy')
            ->withCount('visitedBy')
            ->where('is_visible', true)
            ->orderByDesc('visited_by_count')
            ->take(10)
            ->get();

        $featuredBusinesses = Business::where('is_visible', true)
            ->where('is_featured', true)
            ->where('approval_status', 'approved')
            ->get();

        $recommended = collect();

            if (Auth::check()) {
                $user = Auth::user();
        
                $likedCategories = $user->favorites()
                    ->pluck('category')
                    ->merge($user->visitedPlaces()->pluck('category'))
                    ->unique();
        
                $recommended = Business::where('is_visible', true)
                    ->whereIn('category', $likedCategories)
                    ->whereNotIn('id', $user->favorites->pluck('id'))
                    ->whereNotIn('id', $user->visitedPlaces->pluck('id'))
                    ->inRandomOrder()
                    ->take(10)
                    ->get();
            }

        return view('pages.home', [
            'featuredBusinesses' => $featuredBusinesses,
            'hotels' => Business::where('is_visible', true)->where('category', 'hotels')->get(),
            'restaurants' => Business::where('is_visible', true)->where('category', 'restaurants')->get(),
            'inns' => Business::where('is_visible', true)->where('category', 'inns')->get(),
            'churches' => Business::where('is_visible', true)->where('category', 'churches')->get(),
            'resorts' => Business::where('is_visible', true)->where('category', 'resorts')->get(),
            'mostFavorited' => $mostFavorited,
            'mostVisited' => $mostVisited,
            'mostRated' => $mostRated,
            'recommended' => $recommended,
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function buddy()
    {
        return view('pages.buddy');
    }

    // Add filtering logic for all categories
    public function hotels(Request $request)
    {
        $query = Business::where('is_visible', true)
            ->where('category', 'hotels');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $businesses = $query->get();

        return view('pages.hotels', compact('businesses'));
    }

    public function restaurants(Request $request)
    {
        $query = Business::where('is_visible', true)
            ->where('category', 'restaurants');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $businesses = $query->get();

        return view('pages.restaurants', compact('businesses'));
    }

    public function inns(Request $request)
    {
        $query = Business::where('is_visible', true)
            ->where('category', 'inns');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $businesses = $query->get();

        return view('pages.inns', compact('businesses'));
    }

    public function churches(Request $request)
    {
        $query = Business::where('is_visible', true)
            ->where('category', 'churches');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $businesses = $query->get();

        return view('pages.churches', compact('businesses'));
    }

    public function resorts(Request $request)
    {
        $query = Business::where('is_visible', true)
            ->where('category', 'resorts');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $businesses = $query->get();

        return view('pages.resorts', compact('businesses'));
    }

    public function terms()
    {
        return view ('pages.terms-of-use');
    }

    public function privacy()
    {
        return view ('pages.privacy-policy');
    }

    public function help()
    {
        return view('pages.help-center');
    }
}
