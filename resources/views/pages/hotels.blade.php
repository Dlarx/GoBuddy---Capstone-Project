@extends('layouts.app')

@section('content')
<div class="mt-4 px-4">

    {{-- Search results heading (optional) --}}
    @if(request('search'))
        <div class="mb-4">
            <h2 class="text-lg font-semibold text-gray-700">
                Search results for "{{ request('search') }}"
            </h2>
        </div>
    @endif

    {{-- Category title (mobile only) --}}
    <h2 class="text-xl font-semibold text-[#800000] mb-4 capitalize block md:hidden">
        {{ ucfirst(request()->route()->getName()) }}
    </h2>

    {{-- Livewire dynamic list --}}
    <livewire:business-list 
        :category="request()->route()->getName()" 
        :search="request('search')" 
    />
</div>
@endsection
