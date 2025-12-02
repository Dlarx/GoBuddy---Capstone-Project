@extends('layouts.app')

@section('title', 'Preferences')

@section('content')
@php
    $user = Auth::user();
    $budget = json_decode($user->budget_range ?? '[]', true);
    $accommodation = json_decode($user->accommodation ?? '[]', true);
    $restaurant = json_decode($user->restaurant_preferences ?? '[]', true);
    $activities = json_decode($user->activity_preferences ?? '[]', true);
    $personality = json_decode($user->personality ?? '[]', true);
    $church = $user->church_visits;
@endphp

<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    <!-- Sidebar -->
    <div class="hidden lg:block col-span-3 border-r border-gray-200 bg-white">
        <x-sidebar />
    </div>

    <!-- Main Content -->
    <div class="flex-1 col-span-9 bg-gray-50 p-6 sm:p-8">
        <div class="bg-white p-8 rounded-2xl shadow-md max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold mb-2 flex items-center gap-2">
                <ion-icon name="settings-outline" class="text-[#800000] text-2xl"></ion-icon>
                Preferences
            </h2>
            <p class="text-gray-500 mb-6">Check all that apply</p>

            <form method="POST" action="{{ route('preferences.update') }}">
                @csrf
                @method('PUT')

                <!-- Budget Range -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Budget Range</h3>
                    <p class="text-sm text-gray-500 mb-2">What is your budget?</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach (['Low', 'Mid', 'High'] as $option)
                            <label class="flex items-center">
                                <input type="checkbox" name="budget_range[]" value="{{ $option }}" {{ in_array($option, $budget) ? 'checked' : '' }} class="mr-2">
                                {{ $option }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Accommodation -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Accommodation</h3>
                    <p class="text-sm text-gray-500 mb-2">Where do you prefer to stay during travels?</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach (['Hotels', 'Inns', 'Resorts'] as $option)
                            <label class="flex items-center">
                                <input type="checkbox" name="accommodation[]" value="{{ $option }}" {{ in_array($option, $accommodation) ? 'checked' : '' }} class="mr-2">
                                {{ $option }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Restaurant Preferences -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Restaurant</h3>
                    <p class="text-sm text-gray-500 mb-2">What kind of foods do you like?</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach ([
                            'Asian cuisine',
                            'Western cuisine',
                            'Mediterranean cuisine',
                            'Fast food',
                            'Street food',
                            'Cafes'
                        ] as $option)
                            <label class="flex items-center">
                                <input type="checkbox" name="restaurant_preferences[]" value="{{ $option }}" {{ in_array($option, $restaurant) ? 'checked' : '' }} class="mr-2">
                                {{ $option }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Activities -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Activities</h3>
                    <p class="text-sm text-gray-500 mb-2">What activities do you enjoy while traveling?</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach ([
                            'Nature',
                            'Historical or cultural visits',
                            'Shopping',
                            'Nightlife',
                            'Festivals',
                            'City tours'
                        ] as $option)
                            <label class="flex items-center">
                                <input type="checkbox" name="activity_preferences[]" value="{{ $option }}" {{ in_array($option, $activities) ? 'checked' : '' }} class="mr-2">
                                {{ $option }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Personality -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Personality</h3>
                    <p class="text-sm text-gray-500 mb-2">How would you describe yourself?</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach ([
                            'Adventurous',
                            'Chill',
                            'Foodie',
                            'Nature lover',
                            'Early bird',
                            'Night owl'
                        ] as $option)
                            <label class="flex items-center">
                                <input type="checkbox" name="personality[]" value="{{ $option }}" {{ in_array($option, $personality) ? 'checked' : '' }} class="mr-2">
                                {{ $option }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Church Visits -->
                <div class="mb-6">
                    <h3 class="font-semibold text-lg mb-1">Church Visits</h3>
                    <p class="text-sm text-gray-500 mb-2">Do you visit churches when traveling?</p>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center">
                            <input type="radio" name="church_visits" value="1" {{ $church === 1 ? 'checked' : '' }} class="mr-2">
                            Yes
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="church_visits" value="0" {{ $church === 0 ? 'checked' : '' }} class="mr-2">
                            No
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 text-right">
                    <button type="submit" class="bg-[#800000] text-white px-6 py-2 rounded-lg hover:bg-[#D20103] transition">
                        Save Preferences
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
