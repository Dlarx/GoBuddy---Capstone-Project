<div>
    @if($showSignUpModal)
    <div class="fixed inset-0 flex items-center justify-center z-50"
        wire:click.self="hideModal"
        wire:keydown.escape="hideModal"
        role="dialog" aria-modal="true" tabindex="0">
        
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
            <!-- Close Button -->
            <button wire:click="hideModal"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">
                    &times;
            </button>

            <h2 class="text-2xl font-bold text-center mb-6">Sign up Option</h2>
            <p class="text-sm text-gray-700 mb-8 text-center">
                Do you want to create a regular account or a business account?
            </p>

            <!-- Regular Sign Up -->
            <button wire:click="openUserSignUp"
                class="mx-auto block w-64 bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mb-4 text-center">
                Sign up
            </button>

            <!-- Divider -->
            <div class="flex items-center my-4 w-64 mx-auto">
                <hr class="flex-1 border-gray-300">
                <span class="px-2 text-sm text-gray-500">or</span>
                <hr class="flex-1 border-gray-300">
            </div>

            <!-- Business Account -->
            <button wire:click="openBusinessSignUp" 
            class="mx-auto block w-64 border border-gray-300 py-2 rounded-md text-sm hover:bg-gray-100 transition text-center">
            Create a business account
        </button>

            <!-- Already have an account -->
            <p class="text-sm text-center text-gray-600 mt-6">
                Already have an account?
                <button wire:click="openSignIn" class="text-[#800000] hover:underline font-medium">Sign in</button>
            </p>
        </div>
    </div>
    @endif
</div>
