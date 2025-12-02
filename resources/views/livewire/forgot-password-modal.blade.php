<div>
    @if($show)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-opacity-40"
             wire:click.self="hide"
             wire:keydown.escape="hide"
             role="dialog" aria-modal="true" tabindex="0">
            <div class="relative z-60 w-full max-w-md bg-white p-6 rounded-lg border border-gray-200 shadow-lg">
                <button wire:click="hide"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-xl">&times;</button>

                @if ($step === 1)
                    <h1 class="text-2xl font-bold text-center mb-6">Reset Password</h1>

                    <p class="text-sm text-gray-700 mb-4 text-center">
                        Resetting password for: <strong>{{ $resetEmail }}</strong>
                    </p>

                    <button wire:click="sendOtp"
                        class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mb-4">
                        Send OTP
                    </button>

                @elseif ($step === 2)
                    <h1 class="text-2xl font-bold text-center mb-6">Enter OTP</h1>
                    <p class="text-sm text-gray-600 mb-4 text-center">We sent an OTP to <strong>{{ $resetEmail }}</strong>.</p>

                    @if (session()->has('message'))
                        <p class="text-sm text-green-600 text-center mb-4">{!! session('message') !!}</p>
                    @endif

                    <input type="text" wire:model.defer="otp" placeholder="Enter 6-digit OTP"
                        class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:ring-[#800000] focus:outline-none text-center tracking-widest">
                    @error('otp') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror

                    <button wire:click="verifyOtp"
                        class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mb-4 mt-4">
                        Verify OTP
                    </button>

                @elseif ($step === 3)
                    <h1 class="text-2xl font-bold text-center mb-6">Set New Password</h1>

                    @if (session()->has('message'))
                        <p class="text-sm text-green-600 text-center mb-4">{!! session('message') !!}</p>
                    @endif

                    <input type="password" wire:model.defer="newPassword" placeholder="New password"
                        class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:ring-[#800000] focus:outline-none mb-3">
                    @error('newPassword') <p class="text-xs text-red-500">{{ $message }}</p> @enderror

                    <input type="password" wire:model.defer="newPassword_confirmation" placeholder="Confirm new password"
                        class="mt-1 w-full px-4 py-2 border rounded-md text-sm focus:ring-[#800000] focus:outline-none mb-3">
                    @error('newPassword_confirmation') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    
                    <button wire:click="resetPassword"
                        class="block w-full bg-[#800000] text-white py-2 rounded-md text-sm hover:bg-[#D20103] transition mb-4">
                        Reset Password
                    </button>
                @endif

                <p class="text-sm text-center text-gray-600 mt-4">
                    Remembered your password?
                    <button wire:click="openSignIn" class="text-[#800000] hover:underline font-medium">Sign in</button>
                </p>
            </div>
        </div>
    @endif
</div>
