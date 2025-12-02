<footer class="bg-white border-t border-gray-200 mt-10">
    <!-- Top Section -->
    <div class="max-w-7xl mx-auto px-6 py-10 text-center">
        <div class="flex flex-col md:flex-row justify-center gap-16 text-sm text-gray-700">
            <!-- About Us -->
            <div>
                <ul class="space-y-2">
                    <li><a href="{{ route('about') }}" class="text-gray-900 font-semibold mb-3 hover:text-[#800000]">About us</a></li>
                    <li><a href="{{ route('about') }}#tourism" class="hover:text-[#800000]">Tourism office</a></li>
                    <li><a href="{{ route('about') }}#partnerships" class="hover:text-[#800000]">Partnerships</a></li>
                    <li><a href="{{ route('about') }}#team" class="hover:text-[#800000]">Team</a></li>
                </ul>
            </div>

            <!-- Help and Support -->
            <div>
                <ul class="space-y-2">
                    <li><a href="{{ route('help') }}" class="text-gray-900 font-semibold mb-3 hover:text-[#800000]">Help Center</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-[#800000]">Terms of use</a></li>
                    <li><a href="{{ route ('privacy') }}" class="hover:text-[#800000]">Privacy policy</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-gray-200 py-4 text-xs text-gray-600 font-semibold">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <span class="text-black">©2025 GoBuddy</span>
            <div class="flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    fill="none" viewBox="0 0 24 24" 
                    stroke-width="1.5" stroke="currentColor" 
                    class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5H4.5a2.25 2.25 0 00-2.25 2.25m19.5 0L12 12.75 2.25 6.75" />
                </svg>
                <a href="mailto:lipaculturetourism21@gmail.com" class="text-black hover:text-[#800000]">
                    lipaculturetourism21@gmail.com
                </a>
            </div>
        </div>
    </div>
</footer>
