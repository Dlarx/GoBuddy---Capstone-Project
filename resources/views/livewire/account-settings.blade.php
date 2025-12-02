<div class="w-full max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-center mb-10">
        <ion-icon name="shield-checkmark-outline" class="text-[#800000] text-xl"></ion-icon>
        Login & Security</h1>

    <!-- Password Section -->
    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <span class="text-base text-gray-800 font-semibold">Password</span>
            <button wire:click="openChangePassword" class="text-[#800000] underline hover:text-[#D20103]">
                Change
            </button>            
        </div>
    </div>


    <!-- Delete Account Section -->
    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base text-gray-800 font-semibold">Delete account</p>
                <p class="text-sm text-gray-500">Permanently delete your account</p>
            </div>
            <button wire:click="confirmDelete" class="text-sm text-red-600 hover:underline font-medium">Delete account</button>
        </div>

        @if ($confirming)
            <div class="mt-4 text-sm text-gray-700">
                <p>Are you sure? This action cannot be undone.</p>
                <div class="mt-2 flex gap-4">
                    <button wire:click="deleteAccount" class="text-red-600 hover:underline font-medium">Yes, delete</button>
                    <button wire:click="$set('confirming', false)" class="text-gray-600 hover:underline">Cancel</button>
                </div>
            </div>
        @endif
    </div>
    <livewire:change-password-modal />
</div>


