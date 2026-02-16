@extends('layouts.customer')

@section('title', 'My Pets')

@section('content')
<!-- Header -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">My Pets</h1>
        <p class="text-gray-600 mt-1">Manage your registered pets</p>
    </div>
    <a href="{{ route('customer.pets.create') }}" class="inline-flex items-center bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600 transition font-medium text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Pet
    </a>
</div>

<!-- Success Message -->
@if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    </div>
@endif

<!-- Error Message -->
@if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    </div>
@endif

<!-- Search and Filters Card -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <!-- Search Bar -->
    <form method="GET" action="{{ route('customer.pets.index') }}" class="mb-4">
        @if(request('species'))
            <input type="hidden" name="species" value="{{ request('species') }}">
        @endif
        <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by pet name or breed..."
                   class="w-full pl-10 pr-24 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <div class="absolute right-2 top-1.5 flex gap-1">
                @if(request('search'))
                    <a href="{{ route('customer.pets.index', request('species') ? ['species' => request('species')] : []) }}"
                       class="px-3 py-1.5 text-gray-500 hover:text-gray-700 text-sm">
                        Clear
                    </a>
                @endif
                <button type="submit" class="px-4 py-1.5 bg-primary-500 text-white rounded-md hover:bg-primary-600 transition text-sm font-medium">
                    Search
                </button>
            </div>
        </div>
    </form>

    <!-- Species Filter Tabs -->
    <div class="flex flex-wrap gap-2">
        @php
            $speciesCounts = [
                'all' => \App\Models\Pet::where('owner_id', auth()->id())->count(),
                'dog' => \App\Models\Pet::where('owner_id', auth()->id())->where('species', 'dog')->count(),
                'cat' => \App\Models\Pet::where('owner_id', auth()->id())->where('species', 'cat')->count(),
                'bird' => \App\Models\Pet::where('owner_id', auth()->id())->where('species', 'bird')->count(),
                'other' => \App\Models\Pet::where('owner_id', auth()->id())->whereNotIn('species', ['dog', 'cat', 'bird'])->count(),
            ];
        @endphp

        <a href="{{ route('customer.pets.index') }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ !request('species') ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            All Pets
            <span class="ml-1 {{ !request('species') ? 'text-primary-100' : 'text-gray-400' }}">({{ $speciesCounts['all'] }})</span>
        </a>
        @if($speciesCounts['dog'] > 0)
        <a href="{{ route('customer.pets.index', ['species' => 'dog']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('species') === 'dog' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Dogs
            <span class="ml-1 {{ request('species') === 'dog' ? 'text-amber-100' : 'text-gray-400' }}">({{ $speciesCounts['dog'] }})</span>
        </a>
        @endif
        @if($speciesCounts['cat'] > 0)
        <a href="{{ route('customer.pets.index', ['species' => 'cat']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('species') === 'cat' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Cats
            <span class="ml-1 {{ request('species') === 'cat' ? 'text-purple-100' : 'text-gray-400' }}">({{ $speciesCounts['cat'] }})</span>
        </a>
        @endif
        @if($speciesCounts['bird'] > 0)
        <a href="{{ route('customer.pets.index', ['species' => 'bird']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('species') === 'bird' ? 'bg-sky-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Birds
            <span class="ml-1 {{ request('species') === 'bird' ? 'text-sky-100' : 'text-gray-400' }}">({{ $speciesCounts['bird'] }})</span>
        </a>
        @endif
        @if($speciesCounts['other'] > 0)
        <a href="{{ route('customer.pets.index', ['species' => 'other']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('species') === 'other' ? 'bg-gray-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Other
            <span class="ml-1 {{ request('species') === 'other' ? 'text-gray-100' : 'text-gray-400' }}">({{ $speciesCounts['other'] }})</span>
        </a>
        @endif
    </div>
</div>

<!-- Pets List -->
@if($pets->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No Pets Found</h3>
        <p class="text-gray-500 mb-6">
            @if(request('species') || request('search'))
                No pets match your current filters.
            @else
                Register your pets to book veterinary appointments.
            @endif
        </p>
        <a href="{{ route('customer.pets.create') }}" class="inline-flex items-center bg-primary-500 text-white px-6 py-2.5 rounded-lg hover:bg-primary-600 transition font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Register Your First Pet
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($pets as $pet)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-5">
                    <div class="flex flex-wrap items-start gap-4">
                        <!-- Pet Photo -->
                        <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100">
                            @if($pet->photo)
                                <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center
                                    @switch($pet->species)
                                        @case('dog')
                                            bg-amber-100
                                            @break
                                        @case('cat')
                                            bg-purple-100
                                            @break
                                        @case('bird')
                                            bg-sky-100
                                            @break
                                        @default
                                            bg-pink-100
                                    @endswitch
                                ">
                                    @switch($pet->species)
                                        @case('dog')
                                            <svg class="w-10 h-10 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M18 4c-1 0-2 .5-2.5 1-.5-.5-1.5-1-2.5-1-2 0-3.5 1.5-3.5 3.5 0 .5.1 1 .3 1.5H9c-1.1 0-2 .9-2 2v7c0 1.1.9 2 2 2h6c1.1 0 2-.9 2-2v-7c0-1.1-.9-2-2-2h-.8c.2-.5.3-1 .3-1.5 0-2-1.5-3.5-3.5-3.5zM7 10.5c0-.8.7-1.5 1.5-1.5s1.5.7 1.5 1.5S9.3 12 8.5 12 7 11.3 7 10.5zm8 0c0-.8.7-1.5 1.5-1.5s1.5.7 1.5 1.5-.7 1.5-1.5 1.5-1.5-.7-1.5-1.5z"/>
                                            </svg>
                                            @break
                                        @case('cat')
                                            <svg class="w-10 h-10 text-purple-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2c-5.5 0-10 4.5-10 10s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-2 15l-1-1c-.6-.6-.6-1.5 0-2.1.6-.6 1.5-.6 2.1 0l.9.9 4.9-4.9c.6-.6 1.5-.6 2.1 0 .6.6.6 1.5 0 2.1l-6 6c-.3.3-.7.4-1 .4-.4 0-.8-.1-1-.4z"/>
                                            </svg>
                                            @break
                                        @case('bird')
                                            <svg class="w-10 h-10 text-sky-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M21.9 8.9c-.2-.5-.7-.9-1.2-.9h-4.6l-1.5-3c-.3-.6-.9-1-1.6-1s-1.3.4-1.6 1l-1.5 3H5.3c-.5 0-1 .4-1.2.9-.2.5-.1 1.1.3 1.5l3.5 3.5-1 4.5c-.1.5.1 1.1.5 1.4.4.3 1 .4 1.5.1L12 16l3.1 1.9c.2.1.4.1.6.1.3 0 .6-.1.9-.2.4-.3.6-.9.5-1.4l-1-4.5 3.5-3.5c.4-.4.5-1 .3-1.5z"/>
                                            </svg>
                                            @break
                                        @default
                                            <svg class="w-10 h-10 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                    @endswitch
                                </div>
                            @endif
                        </div>

                        <!-- Pet Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap mb-1">
                                <h3 class="font-semibold text-gray-800 text-lg">{{ $pet->name }}</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    @switch($pet->species)
                                        @case('dog')
                                            bg-amber-100 text-amber-700
                                            @break
                                        @case('cat')
                                            bg-purple-100 text-purple-700
                                            @break
                                        @case('bird')
                                            bg-sky-100 text-sky-700
                                            @break
                                        @default
                                            bg-pink-100 text-pink-700
                                    @endswitch
                                ">
                                    {{ ucfirst($pet->species) }}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    {{ ucfirst($pet->gender) }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 mb-2">
                                @if($pet->breed){{ $pet->breed }}@else Unknown breed @endif
                                @if($pet->age) &bull; {{ $pet->age }}@endif
                            </p>

                            <!-- Stats Row -->
                            <div class="flex flex-wrap gap-4 text-sm">
                                <span class="flex items-center gap-1 text-gray-500">
                                    <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $pet->appointments_count ?? 0 }} {{ Str::plural('appointment', $pet->appointments_count ?? 0) }}
                                </span>
                                @if($pet->weight)
                                    <span class="flex items-center gap-1 text-gray-500">
                                        <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                                        </svg>
                                        {{ $pet->weight }} kg
                                    </span>
                                @endif
                                @if($pet->color)
                                    <span class="flex items-center gap-1 text-gray-500">
                                        <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                        </svg>
                                        {{ $pet->color }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <a href="{{ route('customer.pets.edit', $pet) }}"
                               class="inline-flex items-center px-3 py-1.5 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
                            @if(($pet->appointments_count ?? 0) == 0)
                                <button type="button"
                                        onclick="openDeleteModal('{{ $pet->id }}', '{{ $pet->name }}')"
                                        class="inline-flex items-center px-3 py-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Delete
                                </button>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 text-gray-400 bg-gray-50 rounded-lg cursor-not-allowed text-sm font-medium"
                                      title="Cannot delete - has appointment records">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    Protected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeDeleteModal()"></div>

        <!-- Modal Content -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative bg-white rounded-2xl shadow-xl max-w-md w-full transform transition-all">
                <div class="p-6">
                    <!-- Icon -->
                    <div class="w-14 h-14 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>

                    <!-- Title -->
                    <h3 class="text-lg font-semibold text-gray-800 text-center mb-2">Delete Pet</h3>

                    <!-- Message -->
                    <p class="text-gray-600 text-center mb-6">
                        Are you sure you want to delete <span id="deletePetName" class="font-semibold text-gray-800"></span>?
                        This action cannot be undone.
                    </p>

                    <!-- Actions -->
                    <form id="deleteForm" method="POST" class="flex gap-3">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                                onclick="closeDeleteModal()"
                                class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                            Yes, Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(petId, petName) {
            document.getElementById('deletePetName').textContent = petName;
            document.getElementById('deleteForm').action = '{{ url("my/pets") }}/' + petId;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
@endif
@endsection
