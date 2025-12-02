<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Business;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Itinerary;
use App\Models\ItineraryItem;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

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

        return view('pages.home', [
            'featuredBusinesses' => $featuredBusinesses,
            'hotels' => Business::visible()->where('category', 'hotels')->get(),
            'restaurants' => Business::visible()->where('category', 'restaurants')->get(),
            'inns' => Business::visible()->where('category', 'inns')->get(),
            'churches' => Business::visible()->where('category', 'churches')->get(),
            'resorts' => Business::visible()->where('category', 'resorts')->get(),
            'mostFavorited' => $mostFavorited,
            'mostVisited' => $mostVisited,
            'mostRated' => $mostRated,
        ]);
    }

    public function profile()
    {
        return view('pages.profile');
    }

    public function preferences()
    {
        return view('pages.preferences');
    }

    public function security()
    {
        return view('pages.security');
    }

    public function favorites()
    {
        $businesses = Auth::user()->favorites()->latest()->get();
        return view('pages.favorites', compact('businesses'))
            ->with('title', 'Favorite Places');
    }

    public function visitedPlaces()
    {
        $businesses = Auth::user()->visitedPlaces()->latest()->get();
        return view('pages.visited-places', compact('businesses'))
            ->with('title', 'Visited Places');
    }

    public function show($id)
    {
        $user = User::with('userReviews.reviewer')->findOrFail($id);

        $user->budget_range = json_decode($user->budget_range, true) ?? [];
        $user->accommodation = json_decode($user->accommodation, true) ?? [];
        $user->restaurant_preferences = json_decode($user->restaurant_preferences, true) ?? [];

        return view('user.user-profile', compact('user'));
    }

    public function profileHelpCenter()
    {
        return view('pages.profile-help-center');
    }

    public function itinerary()
    {
        return view('pages.itinerary');
    }

    public function showDetails(Itinerary $itinerary)
    {
        return view('pages.itinerary-details', compact('itinerary'));
    }

    public function storeItem(Request $request, Itinerary $itinerary)
    {
        $dayLabel = $request->input('day_label');

        // If no day_label is passed, create a new day
        if (!$dayLabel) {
            $existingDays = $itinerary->items->pluck('day_label')->unique();
            $nextDayNumber = $existingDays
                ->map(fn($label) => (int) filter_var($label, FILTER_SANITIZE_NUMBER_INT))
                ->filter()
                ->max() + 1;

            $dayLabel = 'Day ' . $nextDayNumber;
        }

        ItineraryItem::create([
            'itinerary_id' => $itinerary->id,
            'day_label' => $dayLabel,
            'date' => '',
            'time' => '',
            'destination' => '',
        ]);

        return redirect()->route('itinerary.details', $itinerary->id);
    }

    public function editItem(Itinerary $itinerary, ItineraryItem $item)
    {
        return view('pages.edit-itinerary-item', compact('itinerary', 'item'));
    }

    public function updateItem(Request $request, Itinerary $itinerary, ItineraryItem $item)
    {
        $request->validate([
            'date' => 'nullable|string|max:255',
            'time' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
        ]);

        $item->update($request->only('date', 'time', 'destination'));

        return redirect()->route('itinerary.details', $itinerary->id);
    }

    public function updateItinerary(Request $request, $itineraryId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $itinerary = Itinerary::findOrFail($itineraryId);
        $itinerary->name = $request->name;
        $itinerary->save();

        return redirect()->back()->with('success', 'Itinerary name updated successfully!');
    }


    public function logout()
    {
        return view('pages.logout');
    }
}
