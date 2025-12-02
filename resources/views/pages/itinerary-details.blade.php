@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 space-y-8">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Itinerary Name -->
    <form method="POST" action="{{ route('itinerary.update', $itinerary->id) }}" 
            class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        @csrf
        @method('PUT')
    
        <input type="text" name="name" value="{{ $itinerary->name }}"
                class="text-2xl font-bold border-b border-gray-300 focus:outline-none focus:border-[#800000] w-full max-w-md">
    
        <button type="submit" class="text-sm bg-[#800000] text-white px-4 py-2 rounded hover:bg-[#a00000] transition">
            Save Name
        </button>
    </form>
  

    <!-- Grouped Itinerary Items by Day -->
    @php
        $grouped = $itinerary->items->groupBy('day_label');
    @endphp

    @php
    use Carbon\Carbon;
    @endphp


    @forelse ($grouped as $day => $items)
        <div class="bg-white p-6 rounded-lg shadow-sm">
            <h3 class="font-semibold text-gray-800 mb-4">{{ $day }}</h3>

            @foreach ($items as $item)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-700 mb-2">
                <div>
                    <label class="block text-xs text-gray-500">Date</label>
                    <input type="text" value="{{ $item->date }}" readonly
                           class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Time</label>
                    <input type="text" 
                        value="{{ \Carbon\Carbon::parse($item->time)->format('g:i A') }}" 
                        readonly
                        class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">Destination</label>
                    <input type="text" value="{{ $item->destination }}" readonly
                           class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>
            </div>
        
            <div class="mt-2 text-right">
                <a href="{{ route('itinerary.item.edit', [$itinerary->id, $item->id]) }}"
                   class="text-sm text-[#800000] hover:underline font-medium">
                    Edit
                </a>
            </div>
        @endforeach
        

            <!-- Add Row Button -->
            <div class="mt-4 text-right">
                <form method="POST" action="{{ route('itinerary.items.store', $itinerary->id) }}">
                    @csrf
                    <input type="hidden" name="day_label" value="{{ $day }}">
                    <button type="submit"
                        class="text-sm bg-[#800000] text-white px-4 py-2 rounded hover:bg-[#a00000] transition">
                        + Add Row
                    </button>
                </form>
            </div>
        </div>
    @empty
        <!-- No Itinerary Items Yet -->
        <div class="bg-white p-6 rounded-lg shadow-sm text-sm text-gray-600">
            No itinerary rows yet.
        </div>
    @endforelse

    <!-- Add Day Button -->
    <div class="text-right">
        <form method="POST" action="{{ route('itinerary.items.store', $itinerary->id) }}">
            @csrf
            <button type="submit"
                class="text-sm bg-[#800000] text-white px-4 py-2 rounded hover:bg-[#a00000] transition">
                + Add Day
            </button>
        </form>
    </div>
</div>
@endsection
