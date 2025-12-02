<div>
    @if ($show)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-opacity-50"
             wire:click.self="hide"
             wire:keydown.escape="hide"
             role="dialog" aria-modal="true" tabindex="0">

            <div class="relative z-60 w-full max-w-md bg-white p-6 rounded-lg border border-gray-200">
                <!-- Close button -->
                <button wire:click="hide"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

                <h1 class="text-2xl font-bold text-center mb-6">Change Password</h1>

                @if ($message)
                    <p class="text-green-600 text-sm text-center mb-3">{{ $message }}</p>
                @endif

                <!-- Current password -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Current Password</label>
                    <input type="password" wire:model.defer="currentPassword"
                           class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 
                           @error('currentPassword') border-red-500 focus:ring-red-500 @else focus:ring-[#800000] @enderror">
                    @error('currentPassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- New password -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" wire:model.defer="newPassword"
                           class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 
                           @error('newPassword') border-red-500 focus:ring-red-500 @else focus:ring-[#800000] @enderror">
                    @error('newPassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm password -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" wire:model.defer="confirmPassword"
                           class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 
                           @error('confirmPassword') border-red-500 focus:ring-red-500 @else focus:ring-[#800000] @enderror">
                    @error('confirmPassword') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Update button -->
                <button wire:click="updatePassword"
                    class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition">
                    Update Password
                </button>
            </div>
        </div>
    @endif
</div>
