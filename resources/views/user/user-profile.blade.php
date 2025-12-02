@extends('layouts.app')

@section('content')
<div class="px-4 py-6 max-w-5xl mx-auto space-y-6">

    {{-- ░░ Top Container: Profile Overview ░░ --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 text-center space-y-3">
        
        {{-- Profile Photo --}}
        @php $photo = $user->profile_photo_path; @endphp
        @if($photo && file_exists(public_path('storage/' . $photo)))
            <img src="{{ asset('storage/' . $photo) }}" 
                 alt="{{ $user->name }}" 
                 class="h-24 w-24 rounded-full object-cover mx-auto">
        @else
            <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mx-auto">
                No Photo
            </div>
        @endif

        {{-- Name & Bio --}}
        <div>
            <h2 class="text-xl font-bold text-[#800000]">{{ $user->name }}</h2>
            <p class="text-sm text-gray-600 mt-1">{{ $user->bio ?? 'No bio available.' }}</p>
        </div>

        {{-- Preferences --}}
        <div class="mt-4 space-y-1 text-sm text-gray-700">
            @php
                $budget = is_array($user->budget_range) ? $user->budget_range : json_decode($user->budget_range ?? '[]', true);
                $accommodation = is_array($user->accommodation) ? $user->accommodation : json_decode($user->accommodation ?? '[]', true);
                $restaurant = is_array($user->restaurant_preferences) ? $user->restaurant_preferences : json_decode($user->restaurant_preferences ?? '[]', true);
                $personality = is_array($user->personality) ? $user->personality : json_decode($user->personality ?? '[]', true);
                $activities = is_array($user->activity_preferences) ? $user->activity_preferences : json_decode($user->activity_preferences ?? '[]', true);
            @endphp

            @if(!empty($budget))
                <div><strong>Budget:</strong> {{ implode(', ', $budget) }}</div>
            @endif
            @if(!empty($accommodation))
                <div><strong>Stays:</strong> {{ implode(', ', $accommodation) }}</div>
            @endif
            @if(!empty($restaurant))
                <div><strong>Food:</strong> {{ implode(', ', $restaurant) }}</div>
            @endif
            @if(!empty($personality))
                <div><strong>Personality:</strong> {{ implode(', ', $personality) }}</div>
            @endif
            @if(!empty($activities))
                <div><strong>Activities:</strong> {{ implode(', ', $activities) }}</div>
            @endif
            @if(!is_null($user->church_visits))
                <div><strong>Church Visits:</strong> {{ $user->church_visits ? 'Yes' : 'No' }}</div>
            @endif
        </div>
    </div>

    {{-- Bottom Containers: Details + Reviews--}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Left Container: User Details --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-2 text-sm text-gray-700">
            <h3 class="text-lg font-semibold text-[#800000] mb-3">User Info</h3>

            <div class="flex items-center gap-2">
                <ion-icon name="calendar-outline" class="text-gray-500 text-lg"></ion-icon>
                <span>Joined: {{ $user->created_at->format('M Y') }}</span>
            </div>

            <div class="flex items-center gap-2">
                <ion-icon name="location-outline" class="text-gray-500 text-lg"></ion-icon>
                <span>{{ $user->address ?? 'N/A' }}</span>
            </div>

            <div class="flex items-center gap-2">
                <ion-icon name="person-outline" class="text-gray-500 text-lg"></ion-icon>
                <span>{{ $user->age ?? 'N/A' }} years old</span>
            </div>

            <div class="flex items-center gap-2">
                <ion-icon name="call-outline" class="text-gray-500 text-lg"></ion-icon>
                <span>{{ $user->phone_number ?? 'N/A' }}</span>
            </div>

            <div class="flex items-center gap-2">
                <ion-icon name="flag-outline" class="text-gray-500 text-lg"></ion-icon>
                <span>{{ $user->user_classification ?? 'N/A' }}</span>
            </div>

            {{-- Socials --}}
            <div class="pt-3 flex gap-3 text-lg">
                @if($user->facebook_link)
                    <a href="{{ $user->facebook_link }}" target="_blank">
                        <ion-icon name="logo-facebook" class="text-[#1877F2]"></ion-icon>
                    </a>
                @endif
                @if($user->instagram_link)
                    <a href="{{ $user->instagram_link }}" target="_blank">
                        <ion-icon name="logo-instagram" class="text-[#E1306C]"></ion-icon>
                    </a>
                @endif
            </div>
        </div>

        {{-- Right Container: Reviews --}}
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-4">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center justify-between">
                Reviews ({{ $user->userReviews->count() }})
                <span class="text-yellow-500 flex items-center">
                    @php $avgRating = $user->userReviews->avg('rating'); @endphp
                    @if($avgRating)
                        <x-heroicon-o-star class="w-5 h-5 mr-1 text-yellow-400" />
                        <span class="font-medium text-gray-700">{{ number_format($avgRating, 1) }}/5</span>
                    @endif
                </span>
            </h2>

            {{-- Review Form --}}
            @auth
                <form id="review-form" action="{{ route('user-reviews.store') }}" method="POST" class="mb-5 space-y-3">
                    @csrf
                    <input type="hidden" name="reviewed_user_id" value="{{ $user->id }}">

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Rating</label>
                        <div class="flex items-center space-x-1 mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" 
                                        class="star text-gray-300 hover:text-yellow-400 transition" 
                                        data-value="{{ $i }}">
                                    <ion-icon name="star"></ion-icon>
                                </button>
                            @endfor
                        </div>
                        <input type="hidden" name="rating" id="rating" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Your Review</label>
                        <textarea name="comment" rows="3" 
                            class="mt-1 w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm" 
                            placeholder="Write your thoughts..."></textarea>
                    </div>

                    <button type="submit" 
                        class="bg-[#800000] hover:bg-[#D20103] text-white px-4 py-2 rounded-md text-sm font-medium">
                        Submit Review
                    </button>
                </form>
            @else
                <p class="text-sm text-center text-gray-600 mt-6">
                    Please sign in to leave a review.
                </p>
            @endauth

            {{-- Existing Reviews --}}
            <div id="reviews-list">
                @forelse($user->userReviews()->latest()->with('reviewer')->get() as $review)
                    <div class="border-t border-gray-100 py-3 first:border-0">
                        <div class="flex items-center justify-between">
                            <h3 class="font-medium text-gray-800">{{ $review->reviewer->name ?? 'Anonymous' }}</h3>
                            <div class="flex items-center space-x-1 text-yellow-400 text-sm">
                                @for ($i = 1; $i <= 5; $i++)
                                    <ion-icon name="{{ $i <= $review->rating ? 'star' : 'star-outline' }}"></ion-icon>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm mt-1">{{ $review->comment }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No reviews yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- JS for star rating --}}
<script>
    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function () {
            const value = this.getAttribute('data-value');
            document.getElementById('rating').value = value;

            document.querySelectorAll('.star').forEach(s => {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-300');
            });

            for (let i = 0; i < value; i++) {
                document.querySelectorAll('.star')[i].classList.remove('text-gray-300');
                document.querySelectorAll('.star')[i].classList.add('text-yellow-400');
            }
        });
    });
</script>
@endsection
