<div>
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">My Itineraries</h2>
        <button wire:click="$set('showModal', true)"
            class="bg-[#800000] text-white px-4 py-2 rounded-md text-sm hover:bg-[#a00000] transition">
            Create
        </button>
    </div>

    <!-- Empty State -->
    @if($itineraries->isEmpty())
        <div class="text-gray-600 text-sm">No itinerary created.</div>
    @else
        <ul class="space-y-4">
            @foreach($itineraries as $itinerary)
                <li class="bg-white p-4 rounded shadow flex justify-between items-center">
                    <span>{{ $itinerary->name }}</span>
                    <a href="{{ route('itinerary.details', $itinerary->id) }}"
                        class="text-sm text-[#800000] hover:underline font-medium">
                        View details
                     </a>                     
                </li>
            @endforeach
        </ul>
    @endif

    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-opacity-40 z-50 flex items-center justify-center"
             wire:click.self="$set('showModal', false)">
            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative">
                <button wire:click="$set('showModal', false)"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

                <h3 class="text-xl font-bold mb-4">Create Itinerary</h3>

                <input type="text" wire:model.defer="name" placeholder="Itinerary name"
                    class="w-full border rounded-md px-4 py-2 text-sm focus:ring-[#800000] focus:outline-none mb-4">
                @error('name') <p class="text-xs text-red-500">{{ $message }}</p> @enderror

                <button wire:click="create"
                    class="w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#a00000] transition">
                    Create
                </button>
            </div>
        </div>
    @endif
</div>
