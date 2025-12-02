<div class="flex flex-wrap gap-4 justify-start px-4 sm:justify-start sm:px-4">
    @forelse ($businesses as $business)
        <div class="w-[95%] max-w-[500px] mx-auto sm:w-[250px] sm:max-w-[250px] sm:mx-0">
            @include('partials.business-card', ['business' => $business])
        </div>
    @empty
        <p class="text-gray-500 mt-4 text-center">No businesses found for {{ ucfirst($category) }}.</p>
    @endforelse
</div>
