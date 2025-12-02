<x-filament::card class="bg-gray-800 text-gray-100">
    <div class="flex justify-between items-center mb-3 text-sm text-gray-400">
        <span>Top Favorites and Visits</span>
        @if($startDate && $endDate)
            <span>({{ $startDate }} → {{ $endDate }})</span>
        @endif
    </div>

    {{-- Top Favorited Businesses --}}
    <h4 class="font-semibold pb-2 mb-3 border-b border-gray-700">
        Top Favorited Businesses
    </h4>

    <ul class="space-y-2 text-sm">
        @forelse($this->topBusinesses() as $b)
            <li class="flex justify-between">
                <div>{{ $b->name }}</div>
                <div class="text-gray-400">{{ $b->favorited_by_count ?? 0 }}</div>
            </li>
        @empty
            <li class="text-gray-400 italic text-xs">No data for this range.</li>
        @endforelse
    </ul>

    {{-- Most Visited Places --}}
    <h4 class="font-semibold pb-2 mt-6 mb-3 border-b border-gray-700">
        Most Visited Places
    </h4>

    <ul class="space-y-2 text-sm">
        @forelse($this->mostVisitedPlaces() as $p)
            <li class="flex justify-between">
                <div>{{ $p->name }}</div>
                <div class="text-gray-400">{{ $p->visits_count ?? 0 }}</div>
            </li>
        @empty
            <li class="text-gray-400 italic text-xs">No data for this range.</li>
        @endforelse
    </ul>
</x-filament::card>
