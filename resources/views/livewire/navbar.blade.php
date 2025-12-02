<nav class="bg-white border-b border-gray-200">
  <div class="mx-auto px-4 h-16 flex items-center justify-between">

    <!-- Mobile: Burger Menu -->
    <div class="md:hidden flex items-center space-x-2">
      <button wire:click="toggleMenu" class="text-2xl">
        <ion-icon name="menu"></ion-icon>
      </button>
    </div>

    <!-- Mobile: Search -->
    <div class="md:hidden flex-1 flex justify-center mx-4">
      <livewire:searchbar />
    </div>

    <!-- Mobile: Auth -->
    <div class="md:hidden flex items-center space-x-2">
      @auth
        <div x-data="{ open: false }" class="relative">
          <button @click="open = !open" class="flex items-center gap-2 px-3 py-1 border rounded text-sm hover:bg-gray-100">
            @php
                $photo = Auth::user()->profile_photo_path;
            @endphp
            <img src="{{ $photo && file_exists(public_path('storage/' . $photo)) 
                ? asset('storage/' . $photo) 
                : asset('/images/user-icon.png') }}" 
                alt="User Icon" 
                class="h-6 w-6 rounded-full shrink-0">
            <span class="truncate max-w-[100px]">{{ Auth::user()->name }}</span>
            <ion-icon name="chevron-down-outline"></ion-icon>
          </button>

          <div x-show="open" @click.outside="open = false"
              x-transition
              class="absolute right-0 mt-2 w-40 bg-white border rounded shadow-lg z-50">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Profile</a>
            <a href="{{ route('preferences') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Preferences</a>
            <a href="{{ route('security') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Login & Security</a>
            <a href="{{ route('favorites') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Favorites</a>
            <a href="{{ route('itinerary') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">My Itineraries</a>
            <a href="{{ route('visited') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Visited</a>
            <a href="{{ route('profileHelpCenter') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Help Center</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Log out</button>
            </form>
          </div>
        </div>
      @else
        <button wire:click="openSignIn" class="px-3 py-1 border border-gray-300 rounded-md text-sm">
            Sign in
        </button>
        <button wire:click="openSignUp" class="px-3 py-1 bg-[#800000] text-white rounded-md text-sm hover:bg-[#D20103]">
            Sign up
        </button>
      @endauth
    </div>


    <!-- Desktop: Full Layout -->
    <div class="hidden md:flex w-full items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center space-x-2 w-1/3">
        <img src="/images/logo.png" alt="GoBuddy Logo" class="h-16 w-16">
        <span class="text-[#800000] font-bold text-2xl">GoBuddy</span>
      </div>

      <!-- Main Navigation -->
      <div class="flex justify-center space-x-6 w-1/3 text-sm font-medium text-gray-700">
        <a href="{{ route('home') }}" class="hover:text-[#800000]">Home</a>
        <a href="{{ route('about') }}" class="hover:text-[#800000]">About us</a>
      </div>

      <!-- Search + Auth -->
      <div class="flex items-center justify-end space-x-3 w-1/3">
        <div class="relative w-full max-w-[180px]">
            <livewire:searchbar />
        </div>

  @auth
      <div x-data="{ open: false }" class="relative">
          <button @click="open = !open" class="flex items-center gap-2 px-3 py-1 border rounded text-sm hover:bg-gray-100">
              @php
                  $photo = Auth::user()->profile_photo_path;
              @endphp
              <img src="{{ $photo && file_exists(public_path('storage/' . $photo)) 
                  ? asset('storage/' . $photo) 
                  : asset('/images/user-icon.png') }}" 
                  alt="User Icon" 
                  class="h-6 w-6 rounded-full shrink-0">
              <span class="truncate max-w-[100px]">{{ Auth::user()->name }}</span>
              <ion-icon name="chevron-down-outline"></ion-icon>
          </button>

          <div x-show="open" @click.outside="open = false"
            x-transition
            class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg z-50">
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Profile</a>
            <a href="{{ route('preferences') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Preferences</a>
            <a href="{{ route('security') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Login & Security</a>
            <a href="{{ route('favorites') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Favorites</a>
            <a href="{{ route('itinerary') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">My Itineraries</a>
            <a href="{{ route('visited') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Visited</a>
            <a href="{{ route('help') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Help Center</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Log out</button>
            </form>
        </div>
      </div>
  @else
      <button wire:click="openSignIn" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-100">
          Sign in
      </button>
      <button wire:click="openSignUp" class="px-3 py-1 bg-[#800000] text-white rounded text-sm hover:bg-[#D20103]">
          Sign up
      </button>
  @endauth
</div>

      </div>
    </div>
  </div>

  <!-- Mobile Drawer -->
  @if($mobileMenuOpen)
    <div class="md:hidden px-4 py-4 space-y-4">
      <div class="flex items-center space-x-2">
        <img src="/images/logo.png" alt="GoBuddy Logo" class="h-10 w-10">
        <span class="text-[#800000] font-bold text-lg">GoBuddy</span>
      </div>
      <a href="{{ route('home') }}" class="block hover:text-[#800000]">Home</a>
      <a href="{{ route('about') }}" class="block hover:text-[#800000]">About us</a>
    </div>
  @endif

  <!-- Sub-Navigation -->
  <div class="border-t border-gray-100">
    <nav class="flex flex-wrap justify-center md:justify-center space-x-0 md:space-x-6 gap-2 md:gap-0 py-3 text-sm font-medium text-gray-600 overflow-x-auto px-4">
      <a href="{{ route('hotels') }}" class="whitespace-nowrap {{ request()->routeIs('hotels') ? 'text-[#800000] underline' : 'text-gray-700 hover:text-[#800000] hover:underline' }}">Hotels</a>
      <a href="{{ route('restaurants') }}" class="whitespace-nowrap {{ request()->routeIs('restaurants') ? 'text-[#800000] underline' : 'text-gray-700 hover:text-[#800000] hover:underline' }}">Restaurants</a>
      <a href="{{ route('inns') }}" class="whitespace-nowrap {{ request()->routeIs('inns') ? 'text-[#800000] underline' : 'text-gray-700 hover:text-[#800000] hover:underline' }}">Inns</a>
      <a href="{{ route('churches') }}" class="whitespace-nowrap {{ request()->routeIs('churches') ? 'text-[#800000] underline' : 'text-gray-700 hover:text-[#800000] hover:underline' }}">Churches</a>
      <a href="{{ route('resorts') }}" class="whitespace-nowrap {{ request()->routeIs('resorts') ? 'text-[#800000] underline' : 'text-gray-700 hover:text-[#800000] hover:underline' }}">Resorts</a>
    </nav>    
  </div>

  <!-- Centralized Modal -->
  <livewire:sign-up-modal />
</nav>
