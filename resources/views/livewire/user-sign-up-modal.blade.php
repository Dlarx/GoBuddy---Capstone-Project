<div>
  @if($showUserSignUpModal)
      <div class="fixed inset-0 z-50 flex items-center justify-center bg-opacity-40"
           wire:click.self="hideModal"
           wire:keydown.escape="hideModal"
           role="dialog" aria-modal="true" tabindex="0">

          <div class="relative z-60 w-full max-w-md max-h-[90vh] overflow-y-auto bg-white p-6 rounded-lg border border-gray-200">
              <!-- close button -->
              <button wire:click="hideModal"
                  class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">
                  &times;
              </button>

              <h1 class="text-2xl font-bold text-center mb-6">Sign up</h1>

              <div class="flex space-x-4 mb-4">
                  <!-- First Name -->
                  <div class="w-1/2">
                      <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                      <input type="text" id="first_name" wire:model.defer="first_name" name="first_name" placeholder="First Name"
                          class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                      @error('first_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                  </div>

                  <!-- Last Name -->
                  <div class="w-1/2">
                      <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                      <input type="text" id="last_name" wire:model.defer="last_name" name="last_name" placeholder="Last Name"
                          class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                      @error('last_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                  </div>
              </div>

              <!-- Age -->
              <div class="mb-4">
                  <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                  <input
                      type="text"
                      id="age"
                      wire:model.defer="age"
                      name="age"
                      placeholder="Enter your age"
                      inputmode="numeric"
                      maxlength="3"
                      pattern="[0-9]*"
                      oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                      class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]"
                  >
                  @error('age') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <!-- Address -->
              <div class="mb-4">
                  <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                  <input type="text" id="address" wire:model.defer="address" name="address" placeholder="Enter your address"
                      class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                  @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <!-- Gender -->
              <div class="mb-4">
                  <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                  <select id="gender" wire:model.defer="gender" name="gender"
                      class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                      <option value="">Select gender</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                      <option value="Other">Other</option>
                  </select>
                  @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <!-- Email -->
              <div class="mb-4">
                  <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                  <input type="email" id="email" wire:model.defer="email" name="email" placeholder="example@email.com"
                      class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                  @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <!-- Password -->
              <div x-data="{ showPassword: false }" wire:ignore.self class="mb-4">
                  <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                  <div class="relative mt-1">
                      <input :type="showPassword ? 'text' : 'password'"
                          id="password"
                          name="password"
                          wire:model.defer="password"
                          autocomplete="off"
                          placeholder="At least 8 characters"
                          class="w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                      <button type="button"
                          @click="showPassword = !showPassword"
                          class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 text-lg">
                          <ion-icon x-bind:name="showPassword ? 'eye-off-outline' : 'eye-outline'"></ion-icon>
                      </button>
                  </div>
                  @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <!-- Confirm Password -->
              <div x-data="{ showCPassword: false }" wire:ignore.self class="mb-4">
                  <label for="cpassword" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                  <div class="relative mt-1">
                      <input :type="showCPassword ? 'text' : 'password'"
                          id="cpassword"
                          name="cpassword"
                          wire:model.defer="cpassword"
                          autocomplete="off"
                          placeholder="Confirm Password"
                          class="w-full px-4 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-[#800000]">
                      <button type="button"
                          @click="showCPassword = !showCPassword"
                          class="absolute inset-y-0 right-3 flex items-center text-gray-500 hover:text-gray-700 text-lg">
                          <ion-icon x-bind:name="showCPassword ? 'eye-off-outline' : 'eye-outline'"></ion-icon>
                      </button>
                  </div>
                  @error('cpassword') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
              </div>

              <p class="text-xs text-center text-gray-600 mt-6">
                  By creating an account, you agree to the Terms of use and Privacy Policy
              </p>

              <!-- Sign up button -->
              <button wire:click="submitCreate"
                  class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mt-3 mb-4 text-center">
                  Sign up
              </button>

              <div class="flex items-center my-4">
                  <hr class="flex-grow border-gray-300">
                  <span class="px-2 text-sm text-gray-500">or</span>
                  <hr class="flex-grow border-gray-300">
              </div>

              <!-- Google sign up -->
              <a href="{{ route('google.signup') }}"
                  class="flex items-center justify-center gap-2 w-full py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-100 transition">
                  <ion-icon name="logo-google" class="text-red-500 text-lg"></ion-icon>
                  <span>Sign up with Google</span>
              </a>

              <p class="text-sm text-center text-gray-600 mt-6">
                  Already have an account?
                  <button wire:click="openSignIn" class="text-[#800000] hover:underline font-medium">Sign in</button>
              </p>
          </div>
      </div>
  @endif
  <livewire:sign-up-modal />
</div>
