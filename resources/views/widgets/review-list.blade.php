@php
    $reviews = $this->getReviews();
    $avgRating = $reviews->avg('rating');
@endphp

<div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 h-auto flex flex-col">
    <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-white flex justify-between items-center">
        Reviews ({{ $reviews->total() }})
        @if($avgRating)
            <span class="flex items-center text-yellow-400 text-sm">
                <x-heroicon-o-star class="w-5 h-5 mr-1" />
                {{ number_format($avgRating, 1) }}/5
            </span>
        @endif
    </h3>

    {{-- Scrollable list area --}}
    <div class="overflow-y-auto max-h-80 pr-2 space-y-4">
        @forelse ($reviews as $review)
            <div class="border-b pb-3 text-sm text-gray-700 dark:text-gray-300">
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-800 dark:text-white">
                        {{ $review->user->name ?? 'Anonymous' }}
                    </span>

                    <div class="flex space-x-1 text-yellow-400 text-sm">
                        @for ($i = 1; $i <= 5; $i++)
                            <ion-icon name="{{ $i <= $review->rating ? 'star' : 'star-outline' }}"></ion-icon>
                        @endfor
                    </div>
                </div>

                <p class="mt-1 text-gray-600 dark:text-gray-400 leading-relaxed">
                    {{ $review->comment }}
                </p>

                <p class="text-xs text-gray-500 mt-1 italic">
                    For: {{ $review->business->name ?? 'Unknown Business' }}
                </p>

                <p class="text-xs text-gray-400 mt-1">{{ $review->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-500 dark:text-gray-400">No reviews yet.</p>
        @endforelse
    </div>

    {{-- Pagination (centered + Tailwind-styled) --}}
    <div class="mt-4 flex justify-center">
        {{ $reviews->links() }}
    </div>
</div>
