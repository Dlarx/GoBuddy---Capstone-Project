<div>
    @if($showSignInModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center"
             wire:click.self="hideModal"
             wire:keydown.escape="hideModal"
             role="dialog" aria-modal="true" tabindex="0">

            <div class="relative z-60 w-full max-w-md bg-white p-6 rounded-lg border border-gray-200">
                <!-- close button -->
                <button wire:click="hideModal"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">
                    &times;
                </button>

                <h1 class="text-2xl font-bold text-center mb-6">Sign in</h1>

                <!-- Email -->
                <div class="mb-6">
                  <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                  <input type="email" id="email" wire:model.defer="email" name="email" placeholder="example@email.com"
                    class="mt-2 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2
                    @error('email') border-red-500 focus:ring-red-500 @else focus:ring-[#800000] @enderror">
                  
                  <p class="text-xs text-red-500 mt-1 mb-1">
                    @error('email') {{ $message }} @enderror
                  </p>
                </div>

                <!-- Password -->
                <div x-data="{ showPassword: false }" wire:ignore.self class="mb-6">
                  <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                  <div class="relative mt-2">
                      <input :type="showPassword ? 'text' : 'password'"
                             id="password"
                             wire:model.defer="password"
                             name="password"
                             placeholder="Password"
                             class="w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2
                             @error('password') border-red-500 focus:ring-red-500 @else focus:ring-[#800000] @enderror">
              
                      <!-- Toggle Icon -->
                      <button type="button"
                              @click="showPassword = !showPassword"
                              class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 text-lg">
                          <ion-icon :name="showPassword ? 'eye-off-outline' : 'eye-outline'"></ion-icon>
                      </button>
                  </div>
              
                  <p class="text-xs text-red-500 mt-1 mb-1">
                      @error('password') {{ $message }} @enderror
                  </p>
              
                  <!-- Forgot Password Link -->
                  <p class="text-sm text-right text-[#800000] hover:underline mt-1">
                      <button wire:click="openForgotPassword" type="button">Forgot password?</button>
                  </p>
              </div>              

                <!-- Sign in button -->
                <button wire:click="submitLogin" class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mb-4 text-center">
                    Sign in
                </button>

                <div class="flex items-center my-4">
                  <hr class="flex-grow border-gray-300">
                  <span class="px-2 text-sm text-gray-500">or</span>
                  <hr class="flex-grow border-gray-300">
                </div>

                <!-- Google sign in -->
                <a href="{{ route('google.login') }}"
                  class="flex items-center justify-center gap-2 w-full py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-100 transition">
                  <ion-icon name="logo-google" class="text-red-500 text-lg"></ion-icon>
                  <span>Continue with Google</span>
                </a>


                <p class="text-sm text-center text-gray-600 mt-6">
                  Don't have an account?
                  <button wire:click="openSignUp" class="text-[#800000] hover:underline font-medium">Sign up</button>
                </p>
            </div>
        </div>
    @endif
    @livewire('forgot-password-modal')
    <livewire:sign-up-modal />
</div>
