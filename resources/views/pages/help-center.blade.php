@extends('layouts.app')

@section('content')
<!-- Help Center -->
<section id="help-center" class="bg-white text-gray-800 min-h-screen flex items-center justify-center px-6 py-16">
    <div class="w-full max-w-4xl text-left">
        <h2 class="text-4xl font-bold text-center mb-8">Help Center</h2>
        <p class="text-center mb-12">
            We’re here to make your travel experience smoother. Browse our guides below or<br>
            contact us if you need extra help.
        </p>

        <!-- Help Content -->
        <div class="space-y-12 text-base text-gray-700 leading-relaxed">
            <div>
                <h3 class="text-xl font-bold mb-2">How to Create an Account</h3>
                <p>
                    To create an account, click the <strong>Sign Up</strong> button located at the top-right corner. Select which type of account you want to create, then provide all necessary information.
                </p>
                <p class="mt-2 font-semibold">User Account:</p>
                <ul class="list-disc list-inside ml-4">
                    <li>First Name</li>
                    <li>Last Name</li>
                    <li>Email</li>
                    <li>Password</li>
                </ul>
                <p class="mt-2 font-semibold">Business Account:</p>
                <ul class="list-disc list-inside ml-4">
                    <li>Email</li>
                    <li>Password</li>
                    <li>Business information (name, type, description, contact person, etc.)</li>
                </ul>
                <p class="mt-2">
                    After providing all necessary information, click <strong>Sign Up</strong> or use the <strong>Sign up with Google</strong> button.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-2">How to Login</h3>
                <p>
                    If you already have an account, click the <strong>Sign In</strong> button at the top-right corner. A pop-up will appear — fill out the fields to log in.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-2">Navigating the Homepage</h3>
                <p>Inside the header at the top of the page, you’ll find:</p>
                <ul class="list-disc list-inside ml-4">
                    <li><strong>Home</strong> – Returns you to the homepage</li>
                    <li><strong>About Us</strong> – Scrolls to the about section</li>
                    <li><strong>Hotels, Restaurants, Inns, Churches, Resorts</strong> – Browse destinations</li>
                    <li><strong>Search Bar</strong> – Type to see clickable suggestions</li>
                    <li><strong>Profile</strong> – Access or update your account</li>
                    <li><strong>Categories</strong> – “Places to Explore” and “Most Rated Places” help you choose</li>
                    <li><strong>Find Buddy</strong> – Top-center button to browse travel buddies</li>
                </ul>
                <p class="mt-2">
                    Click any destination to view full details (location, photos, reviews, etc.). Use filters on the left to refine buddy options.
                </p>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-2">Planning Your Trip</h3>
                <p><strong>Searching for Destinations:</strong> Use the search bar at the top-right corner and select your preferred option.</p>
                <p class="mt-2"><strong>Viewing Attraction Details:</strong> Click a destination to see address, photos, reviews, hours, and more.</p>
                <p class="mt-2"><strong>Adding to Favorites:</strong> Click “Add to favorites” on any destination you want to save.</p>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-2">Account and Privacy</h3>
                <p>Click the <strong>Profile</strong> button at the top-right to manage your account:</p>
                <ul class="list-disc list-inside ml-4">
                    <li><strong>Profile</strong> – Update personal info</li>
                    <li><strong>Preferences</strong> – Modify your preferences</li>
                    <li><strong>Login & Security</strong> – Change password or delete account</li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-bold mb-2">Contact Support</h3>
                <p>
                    For questions, issues, or feedback, our team is ready to help. Reach out via:
                </p>
                <ul class="list-disc list-inside ml-4">
                    <li><strong>Email:</strong> lipaculturetourism21@gmail.com</li>
                    <li><strong>Facebook:</strong> <a href="https://www.facebook.com/LipaCityCultureAndArtsCouncil" class="text-[#800000] hover:underline">Lipa City Culture and Arts Council</a></li>
                </ul>
            </div>

            <!-- Centered Image Placeholder -->
            <div class="flex justify-center mb-12">
                <img src="{{ asset('images/tourism.png') }}" alt="Help Center Illustration" class="max-w-md w-full rounded-lg shadow-md">
            </div>
        </div>
    </div>
</section>
@endsection
