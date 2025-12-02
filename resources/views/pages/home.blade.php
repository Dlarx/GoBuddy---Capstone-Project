@extends('layouts.app')

@section('content')
<style>
    .scroll-container {
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .scroll-container::-webkit-scrollbar {
        display: none;
    }

    html, body {
        overflow-x: hidden;
    }
</style>

{{-- Banner --}}
<div class="w-full px-4 mt-6 flex justify-center">
    <div class="text-center p-6 max-w-3xl w-full">
        <h2 class="text-2xl font-bold text-[#800000] mb-2">
            Find the perfect travel buddy for you!
        </h2>
        <p class="text-gray-600 mb-4">
            Travel together, make memories that last.
        </p>

        @if(Auth::check())
            <a href="{{ route('buddy') }}"
               class="inline-block bg-[#800000] text-white px-6 py-2 rounded-lg hover:bg-[#D20103] transition">
                Find your buddy
            </a>
        @else
            <a href="{{ route('home') }}"
               onclick="alert('Please log in first to find your buddy.')"
               class="inline-block bg-[#800000] text-white px-6 py-2 rounded-lg hover:bg-[#D20103] transition">
                Find your buddy
            </a>
        @endif
    </div>
</div>

{{-- Desktop Layout --}}
<div class="hidden md:block px-4 space-y-10 mt-6">

    {{-- Featured Places --}}
    @if($featuredBusinesses->isNotEmpty())
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Featured Places</h2>
        <div class="scroll-container flex gap-4 pb-2">
            @foreach ($featuredBusinesses as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        </div>
    @endif

    {{-- Recommended for You --}}
    @if(isset($recommended) && $recommended->isNotEmpty())
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Recommended for You</h2>
        <div class="scroll-container flex gap-4 pb-2">
            @foreach ($recommended as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        </div>
    @endif

    {{-- Places to Explore --}}
    <div class="flex justify-between items-center mt-6">
        <h2 class="text-xl font-semibold text-[#800000]">Places to Explore</h2>
        <div class="flex space-x-2">
            <button id="prevBtn" class="bg-[#800000] hover:bg-[#D20103] text-white px-3 py-1 rounded-md text-sm">
                ← Prev
            </button>
            <button id="nextBtn" class="bg-[#800000] hover:bg-[#D20103] text-white px-3 py-1 rounded-md text-sm">
                Next →
            </button>
        </div>
    </div>

    <div id="scrollContainer" class="scroll-container mt-4 flex gap-4 pb-4 scroll-smooth">
        @foreach ([$hotels, $restaurants, $inns, $churches, $resorts] as $category)
            @foreach ($category as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        @endforeach
    </div>

    {{-- Most Rated --}}
    @if($mostRated->isNotEmpty())
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Most Rated Places</h2>
        <div class="scroll-container flex gap-4 pb-2">
            @foreach ($mostRated as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        </div>
    @endif

    {{-- Most Favorite --}}
    @if($mostFavorited->isNotEmpty())
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Most Favorite Places</h2>
        <div class="scroll-container flex gap-4 pb-2">
            @foreach ($mostFavorited as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        </div>
    @endif

    {{-- Most Visited --}}
    @if($mostVisited->isNotEmpty())
        <h2 class="text-xl font-semibold text-[#800000] mb-4">Most Visited Places</h2>
        <div class="scroll-container flex gap-4 pb-2">
            @foreach ($mostVisited as $business)
                <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                    @include('partials.business-card', ['business' => $business])
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Mobile Layout --}}
<div class="md:hidden px-4 space-y-6">
    <h2 class="text-xl font-semibold text-[#800000] mb-2">Explore All Categories</h2>

    @foreach ([
        'Featured Places' => $featuredBusinesses,
        'Recommended for You' => $recommended ?? collect(),
        'Hotels' => $hotels,
        'Restaurants' => $restaurants,
        'Inns' => $inns,
        'Churches' => $churches,
        'Resorts' => $resorts,
        'Most Rated Places' => $mostRated,
        'Most Favorite Places' => $mostFavorited,
        'Most Visited Places' => $mostVisited,
    ] as $category => $businesses)
        @if($businesses->isNotEmpty())
            <h3 class="text-lg font-semibold text-gray-700 mb-2">{{ $category }}</h3>
            <div class="scroll-container flex gap-4 pb-2">
                @foreach ($businesses as $business)
                    <div class="min-w-[250px] max-w-[250px] flex-shrink-0">
                        @include('partials.business-card', ['business' => $business])
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
</div>

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            alert("{{ session('error') }}");
        });
    </script>
@endif

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            alert("{{ session('success') }}");
        });
    </script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scrollContainer = document.getElementById('scrollContainer');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    const scrollAmount = 300;

    nextBtn.addEventListener('click', () => {
        scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    });

    prevBtn.addEventListener('click', () => {
        scrollContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
    });
});
</script>
@endsection
