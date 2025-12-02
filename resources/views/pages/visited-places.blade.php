@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    <!-- Sidebar -->
    <div class="hidden lg:block col-span-3 border-r border-gray-200 bg-white">
        <x-sidebar />
    </div>

    <!-- Main Content -->
    <div class="flex-1 col-span-9 bg-gray-50 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">
                <ion-icon name="briefcase-outline" class="text-[#800000] text-xl"></ion-icon>
                Visited Places</h1>

            @if($businesses->isEmpty())
                <p class="text-gray-500 text-sm">You haven’t marked any places as visited yet.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($businesses as $business)
                        <div class="bg-white shadow-sm rounded-lg p-4 border border-gray-200">
                            @if($business->photo_path)
                                <img src="{{ asset('storage/' . $business->photo_path) }}"
                                     alt="{{ $business->name }}"
                                     class="w-full h-40 object-cover rounded-md mb-3">
                            @endif

                            <h2 class="text-lg font-semibold text-gray-800">{{ $business->name }}</h2>
                            <p class="text-sm text-gray-500 mb-2">{{ ucfirst($business->category) }}</p>
                            <p class="text-gray-600 text-sm line-clamp-2">{{ $business->description }}</p>

                            <a href="{{ route('business.show', $business->id) }}"
                               class="mt-3 inline-block text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                                View Details →
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
