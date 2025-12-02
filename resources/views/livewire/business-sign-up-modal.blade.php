<div>
    @if($showBusinessSignUpModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center"
        wire:click.self="hideModal"
        wire:keydown.escape="hideModal"
        role="dialog" aria-modal="true" tabindex="0">

        <div class="relative z-60 w-full max-w-md bg-white p-6 rounded-lg border border-gray-200 shadow-lg">
            <!-- Close Button -->
            <button wire:click="hideModal"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl"
                    aria-label="Close modal">
                &times;
            </button>

            <h1 class="text-2xl font-bold text-center mb-6">Business Account Sign Up</h1>

            <!-- Email -->
            <div class="mb-4">
                <label for="business_email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="business_email" wire:model.defer="business_email" name="business_email"
                    placeholder="example@email.com"
                    class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                @error('business_email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Business Password -->
            <div x-data="{ showBusinessPassword: false }" wire:ignore.self class="mb-4">
                <label for="business_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <div class="relative mt-1">
                    <input :type="showBusinessPassword ? 'text' : 'password'"
                        id="business_password"
                        name="business_password"
                        wire:model.defer="business_password"
                        autocomplete="off"
                        placeholder="At least 8 characters"
                        class="w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">

                    <!-- Toggle Icon -->
                    <button type="button"
                            @click="showBusinessPassword = !showBusinessPassword"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 text-lg">
                        <ion-icon x-bind:name="showBusinessPassword ? 'eye-off-outline' : 'eye-outline'"></ion-icon>
                    </button>
                </div>
                @error('business_password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Confirm Business Password -->
            <div x-data="{ showBusinessCPassword: false }" wire:ignore.self class="mb-4">
                <label for="business_cpassword" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                <div class="relative mt-1">
                    <input :type="showBusinessCPassword ? 'text' : 'password'"
                        id="business_cpassword"
                        name="business_cpassword"
                        wire:model.defer="business_cpassword"
                        autocomplete="off"
                        placeholder="Confirm Password"
                        class="w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">

                    <!-- Toggle Icon -->
                    <button type="button"
                            @click="showBusinessCPassword = !showBusinessCPassword"
                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 text-lg">
                        <ion-icon x-bind:name="showBusinessCPassword ? 'eye-off-outline' : 'eye-outline'"></ion-icon>
                    </button>
                </div>
                @error('business_cpassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>


            <!-- Next Button -->
            <button wire:click="submitNext"
                    class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mt-3 mb-4 text-center">
                Next
            </button>

            <!-- Sign In Redirect -->
            <p class="text-sm text-center text-gray-600 mt-6">
                Already have an account?
                <button wire:click="openSignIn" class="text-[#800000] hover:underline font-medium">Sign in</button>
            </p>
        </div>
    </div>
    @endif
</div>
