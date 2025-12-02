<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Business;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function showBusinessForm()
    {
        $barangays = json_decode(File::get(resource_path('data/barangays-lipa.json')));
        $categories = json_decode(File::get(resource_path('data/categories-lipa.json')));

        return view('auth.business-sign-up-info', compact('barangays', 'categories'));
    }

    public function show($id)
    {
        $business = Business::findOrFail($id);
    
        $hasVisited = false;
        if (Auth::check()) {
            $hasVisited = Auth::user()
                ->visitedPlaces()
                ->where('business_id', $business->id)
                ->exists();
        }
    
        return view('business.show', compact('business', 'hasVisited'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'price_min' => 'required|numeric|min:0',
            'price_max' => 'required|numeric|min:0',
            'description' => 'required|string',
            'barangay' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'contact_person' => 'nullable|string|max:255',
            'phone_number' => ['required', 'regex:/^09\d{9}$/'],
            'directions_struct.first_leg.drop_off' => 'required|string|max:255',
            'directions_struct.last_mile' => 'required|string',
        ]);
    
        $business = new Business();
        $business->name = $validated['name'];
        $business->slug = Str::slug($validated['name']) . '-' . uniqid();
        $business->category = $validated['category'];
        $business->price_min = $validated['price_min'];
        $business->price_max = $validated['price_max'];
        $business->description = $validated['description'];
        $business->barangay = $validated['barangay'];
        $business->province = 'Batangas';
        $business->city = 'Lipa City';
        $business->latitude = $validated['latitude'];
        $business->longitude = $validated['longitude'];
        $business->contact_person = $request->input('contact_person');
        $business->phone_number = $request->input('phone_number');
        $business->owner_id = Auth::id();
    
        // Merge directions with defaults
        $directions = $request->input('directions_struct', []);
        $directions['first_leg'] = array_merge([
            'mode' => 'Bus',
            'route' => 'Batangas City Bus',
            'fare' => '₱230',
            'boarding_point' => 'JAM Liner Cubao Terminal',
            'drop_off' => $directions['first_leg']['drop_off'] ?? '',
        ], $directions['first_leg'] ?? []);
        $directions['last_mile'] = $directions['last_mile'] ?? '';
    
        $business->directions_struct = $directions;
    
        // (Optional readable summary)
        $business->directions = "Mode: {$directions['first_leg']['mode']}, "
            . "Route: {$directions['first_leg']['route']}, "
            . "Fare: {$directions['first_leg']['fare']}, "
            . "Boarding: {$directions['first_leg']['boarding_point']}, "
            . "Drop-off: {$directions['first_leg']['drop_off']}, "
            . "Last Mile: {$directions['last_mile']}.";
    
        // Default approval values
        $business->is_visible = false;
        $business->is_approved = false;
        $business->approval_status = 'pending';
        $business->rejection_reason = null;
    
        // Save weekly business hours
        $days = ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'];
        $hours = [];
        foreach ($days as $day) {
            $hours[$day] = [
                'enabled' => $request->boolean("hours.{$day}.enabled"),
                'open' => $request->input("hours.{$day}.open"),
                'close' => $request->input("hours.{$day}.close"),
            ];
        }
        $business->hours = $hours;
    
        $business->save();
    
        return redirect()->route('home')->with(
            'success',
            'Your business has been submitted for admin approval. You will be notified once it’s reviewed.'
        );
    }
}
