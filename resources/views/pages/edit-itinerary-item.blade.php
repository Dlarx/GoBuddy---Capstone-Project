@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10 space-y-8">

    <h2 class="text-2xl font-bold mb-6 text-[#800000]">Edit Itinerary Row</h2>

    <form method="POST" action="{{ route('itinerary.item.update', [$itinerary->id, $item->id]) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-gray-700">

            {{--  Date Picker --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Date</label>
                <input type="date" 
                       name="date" 
                       value="{{ old('date', $item->date) }}"
                       class="w-full border rounded-lg px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#800000]">
            </div>

            {{--  Time Picker --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Time</label>
                <input type="time" 
                       name="time" 
                       value="{{ old('time', $item->time) }}"
                       class="w-full border rounded-lg px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#800000]">
            </div>

            {{--  Destination --}}
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Destination</label>
                <input type="text" 
                       name="destination" 
                       value="{{ old('destination', $item->destination) }}"
                       class="w-full border rounded-lg px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#800000]">
            </div>
        </div>

        <div class="text-right">
            <button type="submit"
                    class="bg-[#800000] text-white px-6 py-2 rounded-lg text-sm font-semibold hover:bg-[#a00000] transition">
                Save
            </button>
        </div>
    </form>
</div>
@endsection
