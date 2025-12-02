<a href="{{ route('business.show', $business->id) }}" 
    class="block bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden h-full"> 
 
     {{-- Image --}}
     @if($business->photo_path)
         <img src="{{ asset('storage/' . $business->photo_path) }}" 
              alt="{{ $business->name }}" 
              class="h-32 w-full object-cover">
     @else
         <div class="h-32 bg-gray-200 flex items-center justify-center text-gray-500">
             No Image
         </div>
     @endif
 
     {{-- Info --}}
     <div class="p-3">
         <h3 class="text-sm font-semibold truncate">{{ $business->name }}</h3>
         <p class="text-xs text-gray-600 truncate">
             {{ $business->barangay ?? '' }} {{ $business->city ?? '' }}
         </p>
 
        {{-- Hours --}}
        @if(!empty($business->formatted_hours))
        <div class="text-xs text-gray-500 space-y-1">
            @foreach($business->formatted_hours as $line)
                <div class="flex justify-between">
                    <span>{{ $line['day'] }}</span>
                    <span class="whitespace-nowrap">{{ $line['hours'] }}</span>
                </div>
            @endforeach
        </div>
        @endif
    
         {{-- Price --}}
         @if($business->price_min && $business->price_max)
             <p class="text-sm font-medium mt-1">
                 ₱{{ number_format($business->price_min) }} - ₱{{ number_format($business->price_max) }}
             </p>
         @endif

         {{-- Rating --}}
        @if(isset($business->reviews_avg_rating))
        <div class="flex items-center text-yellow-400 text-xs mt-1">
            @for ($i = 1; $i <= 5; $i++)
                <ion-icon name="{{ $i <= round($business->reviews_avg_rating) ? 'star' : 'star-outline' }}"></ion-icon>
            @endfor
            <span class="ml-1 text-gray-600">
                {{ number_format($business->reviews_avg_rating, 1) }}★
            </span>
        </div>
        @endif
     </div>
 </a>
 