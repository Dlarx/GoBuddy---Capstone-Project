<div class="w-[250px] h-[350px] bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden text-center flex flex-col items-center p-4">

    {{-- Profile Photo --}}
    @php
        $photo = $user->profile_photo_path;
    @endphp
    @if($photo && file_exists(public_path('storage/' . $photo)))
        <img src="{{ asset('storage/' . $photo) }}" alt="{{ $user->name }}"
             class="h-24 w-24 rounded-full object-cover mb-3">
    @else
        <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 mb-3">
            No Photo
        </div>
    @endif

    {{-- Name (clickable) --}}
    <a href="{{ route('user.show', $user->id) }}" class="text-sm font-semibold truncate text-[#800000] hover:underline">
        {{ $user->name }}
    </a>

    {{-- Address --}}
    <p class="text-xs text-gray-600 mt-1 truncate">
        {{ $user->address ?? 'No address provided' }}
    </p>

    {{-- Bio --}}
    <p class="text-xs text-gray-500 mt-2 line-clamp-3">
        {{ $user->bio ?? 'No bio yet' }}
    </p>

    {{-- Preferences --}}
    <div class="mt-3 space-y-1 text-xs text-gray-700">
        @php
            $budget = is_string($user->budget_range) ? json_decode($user->budget_range, true) : $user->budget_range;
            $accommodation = is_string($user->accommodation) ? json_decode($user->accommodation, true) : $user->accommodation;
            $food = is_string($user->restaurant_preferences) ? json_decode($user->restaurant_preferences, true) : $user->restaurant_preferences;
        @endphp
    
        @if(!empty($budget))
            <div><strong>Budget:</strong> {{ implode(', ', $budget) }}</div>
        @endif
        @if(!empty($accommodation))
            <div><strong>Stays:</strong> {{ implode(', ', $accommodation) }}</div>
        @endif
        @if(!empty($food))
            <div><strong>Food:</strong> {{ implode(', ', $food) }}</div>
        @endif
    </div>
    

    {{-- Socials --}}
    <div class="pt-2 flex gap-3 text-lg">
        @if($user->facebook_link)
            <a href="{{ $user->facebook_link }}" target="_blank">
                <ion-icon name="logo-facebook" class="text-[#1877F2]"></ion-icon>
            </a>
        @endif
        @if($user->instagram_link)
            <a href="{{ $user->instagram_link }}" target="_blank">
                <ion-icon name="logo-instagram" class="text-[#E1306C]"></ion-icon>
            </a>
        @endif
    </div>
</div>
