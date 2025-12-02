@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">

    <!-- Back Button + Title -->
    <div class="mb-6 flex items-center gap-2 text-gray-700">
        <a href="{{ route('home') }}" class="text-xl font-bold hover:text-black">&lt;</a>
        <h2 class="text-xl font-semibold">Business Information</h2>
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
    </div>

    @if ($errors->any())
        <div class="text-red-600 text-sm mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form method="POST" action="{{ route('business.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="{ hoursEnabled: true }">
        @csrf    
        <div class="lg:col-span-2 space-y-4">

            <!-- Business Name / Type / Price -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Business Name*</label>
                    <input type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        oninvalid="this.setCustomValidity('Please enter your business name')"
                        oninput="this.setCustomValidity('')"
                        placeholder="Name of business"
                        class="w-full border rounded-lg px-4 py-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type / Category*</label>
                    <select name="category"
                            required
                            oninvalid="this.setCustomValidity('Please select a category')"
                            oninput="this.setCustomValidity('')"
                            class="w-full border rounded-lg px-4 py-2">
                        <option disabled selected>Choose Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}">{{ $category }}</option>
                        @endforeach
                    </select>            
                </div>

                <!-- Price Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price Range (₱)*</label>
                    <div class="flex items-center gap-2">
                        <input type="number"
                            name="price_min"
                            required
                            oninvalid="this.setCustomValidity('Enter minimum price')"
                            oninput="this.setCustomValidity('')"
                            placeholder="Min"
                            class="w-1/2 border rounded-lg px-4 py-2" />

                        <input type="number"
                            name="price_max"
                            required
                            oninvalid="this.setCustomValidity('Enter maximum price')"
                            oninput="this.setCustomValidity('')"
                            placeholder="Max"
                            class="w-1/2 border rounded-lg px-4 py-2" />
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Description*</label>
                <textarea name="description"
                        required
                        oninvalid="this.setCustomValidity('Please describe your business')"
                        oninput="this.setCustomValidity('')"
                        rows="3"
                        placeholder="Brief description about your business"
                        class="w-full border rounded-lg px-4 py-2"></textarea>
            </div>

            <!-- Contact Person -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Contact Person*</label>
                <input type="text" name="contact_person" required class="w-full border rounded-lg px-4 py-2" />
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number*</label>
                <input
                    type="text"
                    name="phone_number"
                    required
                    inputmode="numeric"
                    pattern="09[0-9]{9}"
                    maxlength="11"
                    minlength="11"
                    class="w-full border rounded-lg px-4 py-2"
                    placeholder="09XXXXXXXXX"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                />
            </div>                       

            <!-- Address -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barangay*</label>
                    <select name="barangay"
                            required
                            oninvalid="this.setCustomValidity('Please select a barangay')"
                            oninput="this.setCustomValidity('')"
                            class="w-full border rounded-lg px-4 py-2">
                        <option disabled selected>Select Barangay</option>
                        @foreach ($barangays as $barangay)
                            <option value="{{ $barangay }}">{{ $barangay }}</option>
                        @endforeach
                    </select>                   
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City / Municipality</label>
                    <input type="text" value="Lipa City" readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-700" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Province</label>
                    <input type="text" value="Batangas" readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-700" />
                </div>
            </div>

            <!-- Directions -->
            <div class="space-y-4">
                <label class="block text-base font-semibold text-gray-700">
                    How to get to your business from Cubao, Lipa City?
                </label>
                <p class="text-sm text-gray-600">*Include modes of public transportation... </p>
            
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mode of Transport</label>
                        <input type="text" name="directions_struct[first_leg][mode]" value="Bus"
                               readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-600">
                    </div>
            
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Route Name / Number</label>
                        <input type="text" name="directions_struct[first_leg][route]" value="Batangas City Bus"
                               readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-600">
                    </div>
            
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Estimated Fare</label>
                        <input type="text" name="directions_struct[first_leg][fare]" value="₱230"
                               readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-600">
                    </div>
            
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Boarding Point</label>
                        <input type="text" name="directions_struct[first_leg][boarding_point]" value="JAM Liner Cubao Terminal"
                               readonly class="w-full border rounded-lg px-4 py-2 bg-gray-100 text-gray-600">
                    </div>
            
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Drop-off Point</label>
                        <input type="text" name="directions_struct[first_leg][drop_off]" value="{{ old('directions_struct.first_leg.drop_off') ?? '' }}"
                               required class="w-full border rounded-lg px-4 py-2">
                    </div>
                </div>
            
                <div>
                    <label class="block text-sm font-medium text-gray-700">Last Mile Instructions</label>
                    <textarea name="directions_struct[last_mile]"
                        required
                        oninvalid="this.setCustomValidity('Please provide last mile directions')"
                        oninput="this.setCustomValidity('')"
                        rows="3"
                        placeholder="From LB Mart, ride any Pueblcmobile to Lipa City Hall"
                        class="w-full border rounded-lg px-4 py-2">{{ old('directions_struct.last_mile') }}</textarea>
                </div>
            </div>
            


            <!-- Google Map -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Business Location*</label>
                <div id="map" class="h-40 w-full h-64 rounded-lg border"></div>

                <!-- Hidden inputs to store coordinates -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
            </div>
        </div>

        @php
            // server-side defaults (used for create)
            $defaultHours = [
                'monday'    => ['enabled' => true,  'open' => '09:00', 'close' => '17:00'],
                'tuesday'   => ['enabled' => true,  'open' => '09:00', 'close' => '17:00'],
                'wednesday' => ['enabled' => true,  'open' => '09:00', 'close' => '17:00'],
                'thursday'  => ['enabled' => true,  'open' => '09:00', 'close' => '17:00'],
                'friday'    => ['enabled' => true,  'open' => '09:00', 'close' => '17:00'],
                'saturday'  => ['enabled' => false, 'open' => null,    'close' => null],
                'sunday'    => ['enabled' => false, 'open' => null,    'close' => null],
            ];

            // if editing a business, pass $business to the view and it will fill
            $initialHours = old('hours', isset($business) ? ($business->hours ?? $defaultHours) : $defaultHours);
        @endphp

        <div x-data='{
                hoursEnabled: true,
                hours: @json($initialHours)
            }'
            class="space-y-2"
        >
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-medium">Business Hours</h3>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" x-model="hoursEnabled" class="form-checkbox h-4 w-4 text-red-600"
                    @change="Object.keys(hours).forEach(d => hours[d].enabled = hoursEnabled)"                    />
                    <span class="text-sm" :class="hoursEnabled ? 'text-black' : 'text-gray-400'">Enable/Disable</span>
                </label>
            </div>

            <div class="space-y-2">
                <template x-for="(info, day) in hours" :key="day">
                    <div class="grid grid-cols-3 items-center gap-2">
                        <!-- Hidden field to always submit enabled (0 if unchecked) -->
                        <input type="hidden" :name="`hours[${day}][enabled]`" value="0">

                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                :name="`hours[${day}][enabled]`"
                                value="1"
                                x-model="hours[day].enabled"
                                :disabled="!hoursEnabled"
                                class="form-checkbox h-4 w-4 text-indigo-600" />
                            <span :class="hoursEnabled && hours[day].enabled ? 'text-black' : 'text-gray-400'">
                                <span x-text="day.charAt(0).toUpperCase() + day.slice(1)"></span>
                            </span>
                        </label>

                        <!-- Open -->
                        <input type="time"
                            :name="`hours[${day}][open]`"
                            x-model="hours[day].open"
                            :disabled="!hoursEnabled || !hours[day].enabled"
                            class="border rounded-lg px-2 py-1 text-sm" />

                        <!-- Close -->
                        <input type="time"
                            :name="`hours[${day}][close]`"
                            x-model="hours[day].close"
                            :disabled="!hoursEnabled || !hours[day].enabled"
                            class="border rounded-lg px-2 py-1 text-sm" />
                    </div>
                </template>
            </div>
        </div>
            <!-- Terms + Submit Button -->
            <div class="lg:col-span-3 flex flex-col items-center text-center mt-8">
                <p class="text-xs text-gray-500 max-w-md">
                    By creating an account, you agree to the 
                    <a href="#" class="text-red-600 underline">Terms of Use</a> and 
                    <a href="#" class="text-red-600 underline">Privacy Policy</a>
                </p>

                <button type="submit"
                    class="bg-red-700 hover:bg-red-800 text-white px-12 py-3 rounded-lg mt-4">
                    Submit Business Info
                </button>

                <p class="mt-4 text-sm">
                    Already have an account? <a href="#" class="text-red-700 underline">Sign in</a>
                </p>
            </div>
    </form>


@endsection
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
<script>
    function initMap() {
        const defaultLatLng = { lat: 13.941, lng: 121.167 };

        const map = new google.maps.Map(document.getElementById("map"), {
            center: defaultLatLng,
            zoom: 12,
        });

        const marker = new google.maps.Marker({
            position: defaultLatLng,
            map: map,
            draggable: true,
        });

        // Set initial values
        document.getElementById("latitude").value = defaultLatLng.lat;
        document.getElementById("longitude").value = defaultLatLng.lng;

        // Update hidden inputs when marker is dragged
        marker.addListener("dragend", function () {
            const pos = marker.getPosition();
            document.getElementById("latitude").value = pos.lat();
            document.getElementById("longitude").value = pos.lng();
        });
    }

    window.onload = initMap;
</script>


