@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    <!-- Sidebar -->
    <div class="hidden lg:block col-span-3 border-r border-gray-200 bg-white">
        <x-sidebar />
    </div>

    <!-- Main Content -->
    <div class="flex-1 col-span-9 bg-gray-50 p-6 sm:p-8">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold mb-10">Help Center</h1>

                <div class="space-y-10 text-base leading-relaxed">
                    <div>
                        <h2 class="text-xl font-semibold mb-2">Getting Started</h2>
                        <ol class="list-decimal list-inside ml-4 space-y-1">
                            <li>How to create an account</li>
                            <li>How to log in</li>
                            <li>Navigating the homepage</li>
                        </ol>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold mb-2">Planning Your Trip</h2>
                        <ol class="list-decimal list-inside ml-4 space-y-1">
                            <li>How to search for destinations</li>
                            <li>Viewing attraction details (photos, descriptions, reviews)</li>
                            <li>Adding destinations to your favorites</li>
                        </ol>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold mb-2">Account and Privacy</h2>
                        <ol class="list-decimal list-inside ml-4 space-y-1">
                            <li>Managing your account information</li>
                        </ol>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold mb-2">Contact Support</h2>
                        <ol class="list-decimal list-inside ml-4 space-y-1">
                            <li>Email address</li>
                            <li>Facebook</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
