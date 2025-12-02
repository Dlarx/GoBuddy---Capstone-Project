@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

    {{-- LEFT COLUMN --}}
    <div class="md:col-span-1 space-y-6">

        {{-- Business Info --}}
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <h1 class="text-2xl font-bold text-gray-900">{{ $business->name }}</h1>
            <p class="text-sm text-gray-500 mb-2">{{ ucfirst($business->category) }}</p>
            <p class="text-sm text-justify text-center text-gray-700 leading-relaxed">{{ $business->description }}</p>

            {{-- Hours --}}
            @if(!empty($business->formatted_hours))
            <div class="mt-4">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <ion-icon name="time-outline" class="text-gray-500 text-lg"></ion-icon>
                    Operating Hours
                </h3>
                <ul class="text-sm text-gray-600 space-y-1 mt-1">
                    @foreach($business->formatted_hours as $line)
                    <li class="flex justify-between">
                        <span>{{ $line['day'] }}</span>
                        <span>{{ $line['hours'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Price --}}
            @if($business->price_min && $business->price_max)
            <div class="mt-3 flex items-center gap-2 text-gray-700 text-sm">
                <ion-icon name="cash-outline" class="text-green-600 text-lg"></ion-icon>
                <span>₱{{ number_format($business->price_min) }} - ₱{{ number_format($business->price_max) }}</span>
            </div>
            @endif

            {{-- Contact --}}
            <div class="mt-4 text-sm text-gray-700 space-y-1">
                <p class="flex items-center gap-2">
                    <ion-icon name="person-outline" class="text-gray-500 text-lg"></ion-icon>
                    {{ $business->contact_person }}
                </p>
                <p class="flex items-center gap-2">
                    <ion-icon name="call-outline" class="text-gray-500 text-lg"></ion-icon>
                    {{ $business->phone_number }}
                </p>
                <p class="flex items-center gap-2">
                    <ion-icon name="location-outline" class="text-gray-500 text-lg"></ion-icon>
                    {{ $business->barangay }}, {{ $business->city }}
                </p>
            </div>

            {{-- Directions --}}
            @if($business->directions_struct)
            @php
                $directions = $business->directions_struct;
                $first = $directions['first_leg'] ?? [];
            @endphp
            <div class="mt-6 bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <ion-icon name="navigate-outline" class="text-gray-500 text-xl"></ion-icon>
                    How to get to this business from Cubao, Lipa City
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                    <div>
                        <p class="text-gray-500 font-medium">Mode of Transport</p>
                        <p class="text-gray-800">{{ $first['mode_of_transport'] ?? 'Bus' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Route Name / Number</p>
                        <p class="text-gray-800">{{ $first['route_name'] ?? 'Batangas City Bus' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Estimated Fare</p>
                        <p class="text-gray-800">{{ $first['fare'] ?? '230' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Boarding Point</p>
                        <p class="text-gray-800">{{ $first['boarding_point'] ?? 'JAM Liner Cubao Terminal' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Drop-off Point</p>
                        <p class="text-gray-800">{{ $first['drop_off'] ?? '—' }}</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-gray-500 font-medium">Last Mile Instructions</p>
                    <p class="text-gray-800">{{ $directions['last_mile'] ?? '—' }}</p>
                </div>
            </div>
            @endif

            {{-- Map --}}
            @if($business->latitude && $business->longitude)
            <div class="mt-4">
                <div id="map" class="w-full h-48 rounded-md border"></div>
                <button class="text-indigo-600 text-xs mt-2 underline flex items-center gap-1" onclick="openMap()">
                    <ion-icon name="map-outline" class="text-indigo-600 text-base"></ion-icon>
                    Open with Google Maps
                </button>
            </div>
            @endif

            {{-- Services --}}
            @if(!empty($business->services))
            <div class="mt-5">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                    <ion-icon name="construct-outline" class="text-gray-500 text-lg"></ion-icon>
                    Services
                </h3>
                <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1 text-sm text-gray-700">
                    @foreach($business->services as $service)
                    <li class="flex items-center space-x-2">
                        <ion-icon name="checkmark-circle-outline" class="text-green-500 text-lg"></ion-icon>
                        <span>{{ $service }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>

    {{-- RIGHT COLUMN --}}
    <div class="md:col-span-2 space-y-6">

        {{-- Images Section --}}
        <div x-data="{ open: false, image: '' }" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Photos</h2>

            @php
                $images = [];
                if (!empty($business->photo_path)) {
                    $images[] = $business->photo_path;
                }
                if (isset($business->images)) {
                    $extraImages = is_array($business->images)
                        ? $business->images
                        : (is_string($business->images)
                            ? json_decode($business->images, true)
                            : []);
                    $images = array_merge($images, $extraImages);
                }
            @endphp

            {{-- Modal Viewer --}}
            <div 
                x-show="open" 
                x-transition 
                x-trap.noscroll="open"
                @keydown.escape.window="open = false"
                class="fixed inset-0 bg-opacity-70 flex items-center justify-center z-50"
                tabindex="0"
                role="dialog"
                aria-modal="true"
            >
                <div @click.outside="open = false" class="max-w-full max-h-[80vh] rounded shadow-lg">
                    <img :src="image" class="max-w-full max-h-[80vh] rounded">
                </div>
            </div>

            @if (!empty($images))
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                @foreach ($images as $img)
                <div class="aspect-video rounded-md overflow-hidden cursor-pointer" @click="image = '{{ asset('storage/' . $img) }}'; open = true">
                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $business->name }}"
                        class="object-cover w-full h-full hover:scale-105 transition-transform duration-200">
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-sm">No photos available.</p>
            @endif
        </div>


        {{-- Favorite and Visited --}}
        @auth
        <div class="flex items-center gap-3 mt-4">
            <button id="favorite-btn"
                class="flex items-center gap-1 px-3 py-1.5 rounded-md border text-sm font-medium transition {{ Auth::user()->favorites->contains($business->id) ? 'bg-red-100 text-red-600 border-red-300' : 'bg-white text-gray-600 border-gray-300 hover:bg-red-50' }}">
                <ion-icon name="heart"></ion-icon>
                <span id="favorite-text">
                    {{ Auth::user()->favorites->contains($business->id) ? 'Favorited' : 'Add to Favorites' }}
                </span>
            </button>

            <button id="visited-btn"
                class="flex items-center gap-1 px-3 py-1.5 rounded-md border text-sm font-medium transition {{ Auth::user()->visitedPlaces->contains($business->id) ? 'bg-green-100 text-green-600 border-green-300' : 'bg-white text-gray-600 border-gray-300 hover:bg-green-50' }}">
                <ion-icon name="checkmark-circle-outline"></ion-icon>
                <span id="visited-text">
                    {{ Auth::user()->visitedPlaces->contains($business->id) ? 'Visited' : 'Mark as Visited' }}
                </span>
            </button>
        </div>
        @endauth

        {{-- Reviews --}}
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center justify-between">
                Reviews ({{ $business->reviews->count() }})
                <span class="text-yellow-500 flex items-center">
                    @php $avgRating = $business->reviews->avg('rating'); @endphp
                    @if($avgRating)
                    <x-heroicon-o-star class="w-5 h-5 mr-1 text-yellow-400" />
                    <span class="font-medium text-gray-700">{{ number_format($avgRating, 1) }}/5</span>
                    @endif
                </span>
            </h2>

            {{-- Review Form --}}
            @auth
                @if ($hasVisited)
                    @php
                        $userReview = $business->reviews->where('user_id', auth()->id())->first();
                    @endphp

                    @if ($userReview)
                        {{-- User already has a review --}}
                        <div id="user-review" class="mb-5 bg-gray-50 p-4 rounded-md border border-gray-200 relative">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-semibold text-gray-800">Your Review</h3>
                                <button id="edit-review-btn" class="text-gray-500 hover:text-indigo-600">
                                    <ion-icon name="pencil-outline" class="text-lg"></ion-icon>
                                </button>
                            </div>

                            <div class="flex items-center space-x-1 text-yellow-400 text-sm mb-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <ion-icon name="{{ $i <= $userReview->rating ? 'star' : 'star-outline' }}"></ion-icon>
                                @endfor
                            </div>

                            <textarea id="user-review-text" class="w-full rounded-md border-gray-300 text-sm bg-gray-100 cursor-not-allowed"
                                rows="3" disabled>{{ $userReview->comment }}</textarea>

                            <form id="edit-review-form" action="{{ route('reviews.store') }}" method="POST" class="hidden mt-3">
                                @csrf
                                <input type="hidden" name="business_id" value="{{ $business->id }}">
                                {{-- Editable Stars --}}
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700">Update Rating</label>
                                    <div class="flex items-center space-x-1 mt-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" 
                                                class="edit-star text-gray-300 hover:text-yellow-400 transition {{ $i <= $userReview->rating ? 'text-yellow-400' : '' }}"
                                                data-value="{{ $i }}">
                                                <ion-icon name="star"></ion-icon>
                                            </button>
                                        @endfor
                                    </div>
                                    <input type="hidden" name="rating" id="edit-rating" value="{{ $userReview->rating }}">
                                </div>

                                {{-- Editable Comment --}}
                                <textarea name="comment" rows="3"
                                    class="w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                    placeholder="Update your review...">{{ $userReview->comment }}</textarea>
                                <button type="submit"
                                    class="mt-2 bg-[#800000] hover:bg-red-800 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Update Review
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- If user hasn’t reviewed yet --}}
                        <form id="review-form" action="{{ route('reviews.store') }}" method="POST" class="mb-5">
                            @csrf
                            <input type="hidden" name="business_id" value="{{ $business->id }}">

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700">Your Rating</label>
                                <div class="flex items-center space-x-1 mt-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="star text-gray-300 hover:text-yellow-400 transition"
                                            data-value="{{ $i }}">
                                            <ion-icon name="star"></ion-icon>
                                        </button>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="rating" required>
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700">Your Review</label>
                                <textarea name="comment" rows="3"
                                    class="mt-1 w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                                    placeholder="Write your thoughts..."></textarea>
                            </div>

                            <button type="submit"
                                class="bg-[#800000] hover:bg-red-800 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Submit Review
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-sm text-center text-gray-600 mt-6">
                        You must mark this business as visited before leaving a review.
                    </p>
                @endif
            @else
                <p class="text-sm text-center text-gray-600 mt-6">
                    Please sign in to leave a review.
                </p>
            @endauth

            {{-- Existing Reviews --}}
            <div id="reviews-list">
                @forelse($business->reviews()->latest()->with('user')->get() as $review)
                <div class="border-t border-gray-100 py-3 first:border-0">
                    <div class="flex items-center justify-between">
                        <h3 class="font-medium text-gray-800">{{ $review->user->name ?? 'Anonymous' }}</h3>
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

@if($business->latitude && $business->longitude)
<script>
    function initMap() {
        const loc = { lat: {{ $business->latitude }}, lng: {{ $business->longitude }} };
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: loc
        });
        new google.maps.Marker({
            position: loc,
            map: map,
            title: "{{ $business->name }}"
        });
    }

    function openMap() {
        window.open(`https://www.google.com/maps?q={{ $business->latitude }},{{ $business->longitude }}`);
    }
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&callback=initMap">
</script>
@endif
@endsection

{{-- JS for stars, reviews, and favorite/visited --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
    
        //  define businessId for logging
        const businessId = {{ $business->id }};
    
        //  Log page visit or click
        fetch('/log-action', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ business_id: businessId, action: 'click' })
        }).catch(err => console.warn('Log action failed:', err));
    
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating');
        const form = document.getElementById('review-form');
        const reviewsList = document.getElementById('reviews-list');
        const submitButton = form?.querySelector('button[type="submit"]');
    
        // Handle star selection
        stars.forEach(star => {
            star.addEventListener('click', () => {
                const value = star.dataset.value;
                ratingInput.value = value;
                stars.forEach(s => s.classList.toggle('text-yellow-400', s.dataset.value <= value));
            });
        });
    
        //  Handle review submission (with live refresh)
        form?.addEventListener('submit', async e => {
            e.preventDefault();
    
            submitButton.disabled = true;
            submitButton.textContent = 'Submitting...';
    
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value },
                    body: new FormData(form)
                });
    
                if (response.ok) {
                    // Replace only the reviews list, not entire DOM
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const updatedList = doc.querySelector('#reviews-list');
    
                    if (updatedList) {
                        reviewsList.innerHTML = updatedList.innerHTML;

                        setTimeout(() => {
                            location.reload();
                        }, 800);
                    }

    
                    // Reset form + stars
                    form.reset();
                    ratingInput.value = '';
                    stars.forEach(s => s.classList.remove('text-yellow-400'));
                } else {
                    console.error('Review submission failed');
                    alert('Error submitting review.');
                }
            } catch (err) {
                console.error(err);
                alert('Something went wrong. Try again later.');
            }
    
            submitButton.disabled = false;
            submitButton.textContent = 'Submit Review';
        });
    
        //  Favorite Button
        const favoriteBtn = document.getElementById('favorite-btn');
        const visitedBtn = document.getElementById('visited-btn');
    
        if (favoriteBtn) {
            favoriteBtn.addEventListener('click', () => {
                fetch(`{{ route('business.favorite', $business->id) }}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(res => res.json())
                .then(data => {
                    const text = document.getElementById('favorite-text');
                    if (data.favorited) {
                        favoriteBtn.classList.add('bg-red-100', 'text-red-600', 'border-red-300');
                        favoriteBtn.classList.remove('bg-white', 'text-gray-600', 'border-gray-300');
                        text.textContent = 'Favorited';
                    } else {
                        favoriteBtn.classList.remove('bg-red-100', 'text-red-600', 'border-red-300');
                        favoriteBtn.classList.add('bg-white', 'text-gray-600', 'border-gray-300');
                        text.textContent = 'Add to Favorites';
                    }
                })
                .catch(err => console.error('Favorite toggle failed:', err));
            });
        }
    
        //  Visited Button
        if (visitedBtn) {
            visitedBtn.addEventListener('click', () => {
                fetch(`{{ route('business.visited', $business->id) }}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                })
                .then(res => res.json())
                .then(data => {
                    const text = document.getElementById('visited-text');
                    if (data.visited) {
                        visitedBtn.classList.add('bg-green-100', 'text-green-600', 'border-green-300');
                        text.textContent = 'Visited';
                        location.reload();
                    } else {
                        visitedBtn.classList.remove('bg-green-100', 'text-green-600', 'border-green-300');
                        text.textContent = 'Mark as Visited';
                    }
                })
                .catch(err => console.error('Visited toggle failed:', err));
            });
        }
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const editBtn = document.getElementById('edit-review-btn');
    const editForm = document.getElementById('edit-review-form');
    const userReviewText = document.getElementById('user-review-text');

    if (editBtn && editForm && userReviewText) {
        editBtn.addEventListener('click', () => {
            editForm.classList.toggle('hidden');
            userReviewText.classList.toggle('hidden');
        });
    }
});

// ⭐ Handle editable stars in the edit form
document.addEventListener('DOMContentLoaded', () => {
    const editStars = document.querySelectorAll('.edit-star');
    const editRatingInput = document.getElementById('edit-rating');

    if (editStars.length > 0 && editRatingInput) {
        editStars.forEach(star => {
            star.addEventListener('click', () => {
                const value = star.dataset.value;
                editRatingInput.value = value;

                // Highlight stars up to selected value
                editStars.forEach(s => {
                    if (s.dataset.value <= value) {
                        s.classList.add('text-yellow-400');
                        s.classList.remove('text-gray-300');
                    } else {
                        s.classList.remove('text-yellow-400');
                        s.classList.add('text-gray-300');
                    }
                });
            });
        });
    }
});

</script>


    
    
    
