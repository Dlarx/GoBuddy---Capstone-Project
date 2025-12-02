@extends('layouts.app')

@section('content')
{{-- Banner --}}
<div class="w-full px-6 mt-8 flex flex-col md:flex-row justify-between items-center max-w-6xl mx-auto">
    <div class="text-center md:text-left p-6">
        <h2 class="text-3xl font-bold text-[#800000] mb-2">
            Meet Your Next Travel Buddy 
        </h2>
        <p class="text-gray-600 text-base">
            Browse profiles and find someone who shares your vibe and adventure style.
        </p>
    </div>

    {{-- Search Bar --}}
    <div class="relative w-full md:w-1/3 max-w-md mt-4 md:mt-0">
        <livewire:user-search-bar />
    </div>
</div>

{{-- Suggested Matches --}}
@if($suggestedUsers->count())
    <div class="max-w-6xl mx-auto px-6 mt-10">
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Suggested for You</h2>
        <div class="flex gap-5 overflow-x-auto pb-3 scroll-smooth snap-x snap-mandatory">
            @foreach ($suggestedUsers as $user)
                <div class="min-w-[260px] flex-shrink-0 snap-start">
                    @include('partials.buddy-card', ['user' => $user])
                </div>
            @endforeach
        </div>
        <hr class="my-6 border-gray-300">
    </div>
@endif

{{-- Main Section --}}
<div class="max-w-6xl mx-auto px-6 mt-10 md:grid md:grid-cols-12 gap-6 flex flex-col">

    {{-- Filter Sidebar --}}
    <div class="md:col-span-3 bg-white border border-gray-200 rounded-xl shadow-md p-5 space-y-5">
        <h3 class="text-lg font-semibold text-[#800000] mb-2">Filter Buddies</h3>

        <form method="GET" action="{{ route('buddy') }}" class="space-y-5">
            {{-- Gender --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['Male', 'Female'] as $gender)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="gender[]" value="{{ $gender }}"
                                {{ in_array($gender, request()->get('gender', [])) ? 'checked' : '' }}>
                            {{ $gender }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Age --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Age Group</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['18-24', '25-34', '35-44', '45-54'] as $range)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="age[]" value="{{ $range }}"
                                {{ in_array($range, request()->get('age', [])) ? 'checked' : '' }}>
                            {{ $range }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Tourist Type --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tourist Type</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['Local', 'Foreign'] as $type)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="type[]" value="{{ $type }}"
                                {{ in_array($type, request()->get('type', [])) ? 'checked' : '' }}>
                            {{ $type }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Restaurant Preferences --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Restaurant Preference</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['Asian cuisine', 'Western cuisine', 'Mediterranean cuisine', 'Fast food', 'Street food', 'Cafes'] as $option)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="restaurant_preferences[]" value="{{ $option }}"
                                {{ in_array($option, request()->get('restaurant_preferences', [])) ? 'checked' : '' }}>
                            {{ $option }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Activities --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Activities</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['Nature', 'Historical or cultural visits', 'Shopping', 'Nightlife', 'Festivals', 'City tours'] as $activity)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="activity_preferences[]" value="{{ $activity }}"
                                {{ in_array($activity, request()->get('activity_preferences', [])) ? 'checked' : '' }}>
                            {{ $activity }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Personality --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Personality</label>
                <div class="space-y-1 text-sm text-gray-600">
                    @foreach (['Adventurous', 'Chill', 'Foodie', 'Nature lover', 'Early bird', 'Night owl'] as $trait)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" class="form-checkbox" name="personality[]" value="{{ $trait }}"
                                {{ in_array($trait, request()->get('personality', [])) ? 'checked' : '' }}>
                            {{ $trait }}
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Apply Filters --}}
            <button type="submit"
                class="bg-[#800000] text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-[#A50000] w-full transition">
                Apply Filters
            </button>
        </form>
    </div>

    {{-- Buddy Grid --}}
    <div class="md:col-span-9 space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-[#800000]">All Travel Buddies</h2>
        </div>

        {{-- Desktop Grid --}}
        <div class="hidden sm:grid grid-cols-2 lg:grid-cols-3 gap-5 place-items-center">
            @forelse ($users as $user)
                <div class="w-full max-w-[260px]">
                    @include('partials.buddy-card', ['user' => $user])
                </div>
            @empty
                <p class="text-sm text-gray-500 italic">No buddies found.</p>
            @endforelse
        </div>

        {{-- Mobile Scroll --}}
        <div class="sm:hidden flex gap-4 overflow-x-auto pb-3 scroll-smooth snap-x snap-mandatory">
            @forelse ($users as $user)
                <div class="min-w-[260px] flex-shrink-0 snap-start">
                    @include('partials.buddy-card', ['user' => $user])
                </div>
            @empty
                <p class="text-sm text-gray-500 italic">No buddies found.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
