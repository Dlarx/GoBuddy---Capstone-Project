<div class="bg-white p-6 h-full border-r border-gray-300 w-full">
    <h2 class="text-2xl font-bold mb-6 text-center">Settings</h2>
    <ul class="space-y-4 text-base w-full">
        <li>
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('profile.edit') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="person-outline" class="text-xl"></ion-icon>
                <span>Profile</span>
            </a>
        </li>

        <li>
            <a href="{{ route('preferences') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('preferences') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="settings-outline" class="text-xl"></ion-icon>
                <span>Preferences</span>
            </a>
        </li>

        <li>
            <a href="{{ route('security') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('security') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="shield-checkmark-outline" class="text-xl"></ion-icon>
                <span>Login & Security</span>
            </a>
        </li>
        <li>
            <a href="{{ route('favorites') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('favorites') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="heart-outline" class="text-xl"></ion-icon>
                <span>Favorites</span>
            </a>
        </li>

        <li>
            <a href="{{ route('itinerary') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('itinerary') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
               <ion-icon name="map-outline" class="text-xl"></ion-icon>
                <span>My Iteneraries</span>
            </a>
        </li>

        <li>
            <a href="{{ route('visited') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('visited') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="briefcase-outline" class="text-xl"></ion-icon>
                <span>Visited Places</span>
            </a>
        </li>
        <li>
            <a href="{{ route('profileHelpCenter') }}"
               class="flex items-center gap-3 pl-4 {{ request()->routeIs('help') ? 'text-[#800000] font-semibold' : 'text-gray-700 hover:text-[#800000]' }} transition-colors duration-200">
                <ion-icon name="help-circle-outline" class="text-xl"></ion-icon>
                <span>Help Center</span>
            </a>
        </li>
        <li class="pt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center gap-3 pl-4 text-red-600 hover:text-[#800000] active:text-[#800000] transition-colors duration-200">
                    <ion-icon name="log-out-outline" class="text-xl"></ion-icon>
                    <span>Logout</span>
                </button>
            </form>
        </li>
    </ul>
</div>
