<div id="search-bar" class="relative w-full max-w-md mx-auto">
    <form role="search" class="flex">
        <input
            wire:model.live="search"
            type="search"
            placeholder="Search businesses"
            class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
    </form>

    @if (strlen($search) > 0)
        <div class="absolute z-10 mt-2 w-full bg-white border border-gray-200 rounded-md shadow-lg">
            @forelse ($businesses as $business)
            <a href="{{ route('business.show', $business->id) }}"
               class="block px-4 py-2 border-b border-gray-200 hover:bg-gray-100 transition">
                <div class="flex flex-col ml-1">
                    <span class="text-sm font-medium text-gray-700">{{ $business->name }}</span>
                    <small class="text-xs text-gray-500">{{ ucfirst($business->category) }}</small>
                </div>
            </a>
        @empty
            <div class="px-4 py-2 text-sm text-gray-500">No results found.</div>
        @endforelse        
        </div>
    @endif
</div>
