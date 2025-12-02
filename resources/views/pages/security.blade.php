@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    <!-- Sidebar -->
    <div class="hidden lg:block col-span-3 border-r border-gray-200 bg-white">
        <x-sidebar />
    </div>

    <!-- Main Content -->
    <div class="flex-1 col-span-9 bg-gray-50 p-6 sm:p-8">
            @livewire('account-settings')
        </div>
    </div>
</div>
@endsection
