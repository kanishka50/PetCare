@extends('layouts.shop')

@section('title', 'Select Date & Pet - Book Appointment')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header with Back Link -->
    <div class="mb-8 relative">
        <!-- Back Link - Absolute positioned on left -->
        <a href="{{ route('booking.vets', ['service' => $service->id]) }}" class="absolute left-0 top-1 inline-flex items-center text-gray-500 hover:text-gray-700 text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back
        </a>

        <!-- Centered Title -->
        <div class="text-center">
            <h1 class="text-3xl font-heading font-bold text-gray-600">Select Date & Pet</h1>
            <p class="mt-2 text-gray-500">Choose an available date and select the pet for this appointment.</p>
        </div>
    </div>

    <!-- Booking Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-center">
            <div class="flex items-center">
                <!-- Step 1: Service (Completed) -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="ml-2 text-sm font-medium text-green-600">Service</span>
                </div>

                <!-- Connector -->
                <div class="w-16 md:w-24 h-0.5 bg-green-500 mx-4"></div>

                <!-- Step 2: Vet (Completed) -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <span class="ml-2 text-sm font-medium text-green-600 hidden sm:inline">Vet</span>
                </div>

                <!-- Connector -->
                <div class="w-16 md:w-24 h-0.5 bg-green-500 mx-4"></div>

                <!-- Step 3: Schedule (Active) -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center font-semibold text-sm">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium text-primary-600 hidden sm:inline">Date & Pet</span>
                </div>

                <!-- Connector -->
                <div class="w-16 md:w-24 h-0.5 bg-gray-300 mx-4"></div>

                <!-- Step 4: Confirm -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold text-sm">
                        4
                    </div>
                    <span class="ml-2 text-sm font-medium text-gray-500 hidden sm:inline">Confirm</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Selection Summary -->
    <div class="max-w-3xl mx-auto mb-8 grid grid-cols-1 md:grid-cols-2 gap-3">
        <!-- Selected Service -->
        <div class="flex items-center space-x-3 p-3 bg-secondary-50 rounded-lg">
            <div class="w-10 h-10 rounded-full bg-secondary-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-600">Service</p>
                <p class="font-semibold text-secondary-800">{{ $service->name }}</p>
            </div>
        </div>

        <!-- Selected Vet -->
        <div class="flex items-center space-x-3 p-3 bg-primary-50 rounded-lg">
            <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                @if($vet->veterinarianProfile?->profile_photo)
                    <img src="{{ asset('storage/' . $vet->veterinarianProfile->profile_photo) }}"
                         alt="Dr. {{ $vet->name }}"
                         class="w-10 h-10 rounded-full object-cover">
                @else
                    <span class="text-sm font-bold text-primary-600">{{ substr($vet->name, 0, 1) }}</span>
                @endif
            </div>
            <div>
                <p class="text-xs text-primary-600">Veterinarian</p>
                <p class="font-semibold text-primary-800">Dr. {{ $vet->name }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('booking.schedule.store') }}" method="POST" class="max-w-3xl mx-auto">
        @csrf

        <!-- Date Selection Section -->
        <div class="mb-10">
            <h2 class="text-lg font-semibold text-gray-600 mb-5">Select Date</h2>

            @if(count($availableDates) > 0)
                <div class="grid grid-cols-5 sm:grid-cols-7 md:grid-cols-7 lg:grid-cols-7 gap-1.5">
                    @foreach($availableDates as $dateInfo)
                        @php
                            $carbonDate = \Carbon\Carbon::parse($dateInfo['date']);
                        @endphp
                        <label class="block cursor-pointer">
                            <input type="radio"
                                   name="appointment_date"
                                   value="{{ $dateInfo['date'] }}"
                                   class="peer sr-only"
                                   {{ old('appointment_date') == $dateInfo['date'] ? 'checked' : '' }}
                                   required>
                            <div class="py-2 px-1 text-center border border-gray-200 bg-white transition-all duration-200 peer-checked:border-secondary-500 peer-checked:bg-secondary-50 hover:border-gray-300">
                                <p class="text-[9px] text-gray-400 uppercase leading-none">{{ $carbonDate->format('D') }}</p>
                                <p class="text-base font-bold text-gray-700 leading-tight">{{ $carbonDate->format('d') }}</p>
                                <p class="text-[9px] text-gray-400 leading-none">{{ $carbonDate->format('M') }}</p>
                                <p class="text-[8px] text-secondary-600 mt-0.5 leading-none">{{ $dateInfo['remaining_slots'] }} left</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 bg-gray-50">
                    <p class="text-gray-500">No available dates for this veterinarian.</p>
                    <a href="{{ route('booking.vets', ['service' => $service->id]) }}" class="text-primary-500 hover:text-primary-600 text-sm font-medium mt-2 inline-block">
                        Choose another vet
                    </a>
                </div>
            @endif
        </div>

        <!-- Pet Selection Section -->
        <div class="mb-10">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-semibold text-gray-600">Select Pet</h2>
                @if($pets->count() > 0)
                    <a href="{{ route('customer.pets.create') }}" class="text-secondary-500 hover:text-secondary-600 text-sm font-medium">
                        + Add new pet
                    </a>
                @endif
            </div>

            @if($pets->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    @foreach($pets as $pet)
                        <label class="block cursor-pointer">
                            <input type="radio"
                                   name="pet_id"
                                   value="{{ $pet->id }}"
                                   class="peer sr-only"
                                   {{ old('pet_id') == $pet->id ? 'checked' : '' }}
                                   required>
                            <div class="p-4 text-center border border-gray-200 bg-white transition-all duration-200 peer-checked:border-secondary-500 peer-checked:bg-secondary-50 hover:border-gray-300">
                                <div class="w-12 h-12 mx-auto rounded-full bg-gradient-to-br from-secondary-100 to-secondary-50 flex items-center justify-center mb-2">
                                    <span class="text-lg font-bold text-secondary-600">{{ substr($pet->name, 0, 1) }}</span>
                                </div>
                                <p class="font-medium text-gray-700 text-sm">{{ $pet->name }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ ucfirst($pet->species) }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 bg-gray-50">
                    <p class="text-gray-500 mb-3">You haven't added any pets yet.</p>
                    <a href="{{ route('customer.pets.create') }}" class="inline-flex items-center px-4 py-2 bg-secondary-500 text-white text-sm font-medium hover:bg-secondary-600 transition">
                        Add Your First Pet
                    </a>
                </div>
            @endif
        </div>

        <!-- Reason for Visit Section -->
        <div class="mb-10">
            <h2 class="text-lg font-semibold text-gray-600 mb-5">
                Reason for Visit
                <span class="text-sm font-normal text-gray-400 ml-1">(Optional)</span>
            </h2>

            <textarea name="reason_for_visit"
                      rows="3"
                      placeholder="Briefly describe why you're booking this appointment..."
                      class="w-full px-4 py-3 border border-gray-200 bg-white focus:ring-2 focus:ring-secondary-500 focus:border-transparent resize-none text-gray-700 placeholder-gray-400">{{ old('reason_for_visit') }}</textarea>
        </div>

        <!-- Action Button -->
        @if(count($availableDates) > 0 && $pets->count() > 0)
            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center px-8 py-3 bg-primary-500 text-white font-medium hover:bg-primary-600 transition">
                    Continue to Confirmation
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </button>
            </div>
        @endif
    </form>
</div>
@endsection
