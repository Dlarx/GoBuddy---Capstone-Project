@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    <!-- Sidebar -->
    <div class="hidden lg:block col-span-3 border-r border-gray-200 bg-white">
        <x-sidebar />
    </div>

    <!-- Main Content -->
    <div class="flex-1 col-span-9 bg-gray-50 p-6 sm:p-8">
        <h2 class="text-2xl font-bold mb-8">My Profile</h2>

        <!-- Unified Form -->
        <form id="profileForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @php
                $inputClass = 'w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500';
                $nameParts = explode(' ', Auth::user()->name);
                $firstName = $nameParts[0] ?? '';
                $lastName = isset($nameParts[1]) ? implode(' ', array_slice($nameParts, 1)) : '';
            @endphp

            <!-- Profile Photo -->
            <div class="flex items-center gap-8 mb-10">
                <div class="w-28 h-28 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                    @if(Auth::user()->profile_photo_path)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" class="w-full h-full object-cover" />
                    @else
                        <span class="text-gray-500 text-sm">No Photo</span>
                    @endif
                </div>
                <div>
                    <input type="file" name="profile_photo_path" class="hidden" id="photoInput"
                           onchange="document.getElementById('profileForm').submit()">
                    <label for="photoInput" class="cursor-pointer text-sm text-gray-600 underline">Change</label>
                </div>
            </div>

            <!-- Editable Fields -->
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium">First Name</label>
                    <input type="text" name="first_name" value="{{ $firstName }}" class="{{ $inputClass }}" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Last Name</label>
                    <input type="text" name="last_name" value="{{ $lastName }}" class="{{ $inputClass }}" />
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium">Bio</label>
                    <textarea name="bio" rows="4" class="{{ $inputClass }}">{{ Auth::user()->bio }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="{{ $inputClass }}" disabled />
                </div>
                <div>
                    <label class="block text-sm font-medium">Age</label>
                    <input
                        type="text"
                        name="age"
                        value="{{ Auth::user()->age }}"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="3"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="{{ $inputClass }}"
                        placeholder="Enter your age"
                    />
                </div>
                <div>
                    <label class="block text-sm font-medium">Address</label>
                    <input type="text" name="address" value="{{ Auth::user()->address }}" class="{{ $inputClass }}" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Phone Number</label>
                    <input
                        type="text"
                        name="phone_number"
                        value="{{ Auth::user()->phone_number }}"
                        inputmode="numeric"
                        pattern="09[0-9]{9}"
                        maxlength="11"
                        minlength="11"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="09XXXXXXXXX"
                        class="{{ $inputClass }}"
                        required
                    />
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium">Gender</label>
                    <select name="gender" class="{{ $inputClass }}">
                        <option value="">Select</option>
                        <option value="Male" {{ Auth::user()->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ Auth::user()->gender == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ Auth::user()->gender == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium">User Classification</label>
                    <select name="user_classification" class="{{ $inputClass }}">
                        <option value="">Select</option>
                        <option value="Local" {{ Auth::user()->user_classification == 'Local' ? 'selected' : '' }}>Local</option>
                        <option value="Foreign" {{ Auth::user()->user_classification == 'Foreign' ? 'selected' : '' }}>Foreign</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Facebook Link</label>
                    <input type="url" name="facebook_link" value="{{ Auth::user()->facebook_link }}" class="{{ $inputClass }}" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Instagram Link</label>
                    <input type="url" name="instagram_link" value="{{ Auth::user()->instagram_link }}" class="{{ $inputClass }}" />
                </div>
            </div>

            <button type="submit" class="mt-8 px-6 py-2 bg-[#800000] text-white rounded hover:bg-[#D20103]">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
