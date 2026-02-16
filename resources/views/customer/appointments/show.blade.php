@extends('layouts.customer')

@section('title', 'Appointment Details')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><a href="{{ route('customer.appointments.index') }}" class="text-gray-500 hover:text-primary-600">My Appointments</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">{{ $appointment->appointment_number }}</span></li>
    </ol>
</nav>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    </div>
@endif

<!-- Appointment Header Card -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
    <div class="p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <!-- Appointment Icon -->
                <div class="w-14 h-14 rounded-xl bg-secondary-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $appointment->appointment_number }}</h1>
                    <p class="text-gray-500 text-sm mt-1">{{ $appointment->serviceType->name }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Status Badge -->
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
                    @switch($appointment->status)
                        @case('booked') bg-blue-100 text-blue-700 @break
                        @case('consulted') bg-purple-100 text-purple-700 @break
                        @case('completed') bg-green-100 text-green-700 @break
                        @case('cancelled') bg-red-100 text-red-700 @break
                        @default bg-gray-100 text-gray-700
                    @endswitch
                ">
                    @switch($appointment->status)
                        @case('booked')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            @break
                        @case('consulted')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            @break
                        @case('completed')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @break
                        @case('cancelled')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            @break
                    @endswitch
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
                <!-- Payment Status -->
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
                    {{ $appointment->payment_status === 'paid' ? 'bg-secondary-100 text-secondary-700' : 'bg-amber-100 text-amber-700' }}">
                    @if($appointment->payment_status === 'paid')
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @else
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @endif
                    {{ ucfirst($appointment->payment_status ?? 'Pending') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Appointment Progress (for non-cancelled) -->
    @if(!$appointment->isCancelled())
        <div class="px-6 pb-6">
            <div class="bg-gray-50 rounded-xl p-4">
                <div class="relative">
                    @php
                        $statuses = ['booked', 'consulted', 'completed'];
                        $currentIndex = array_search($appointment->status, $statuses);
                        if ($currentIndex === false) $currentIndex = 0;
                    @endphp
                    <!-- Progress Line Background -->
                    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 rounded-full" style="margin-left: 16.67%; margin-right: 16.67%;"></div>
                    <!-- Progress Line Active -->
                    <div class="absolute top-5 left-0 h-1 bg-secondary-500 rounded-full transition-all duration-500" style="margin-left: 16.67%; width: {{ $currentIndex > 0 ? (($currentIndex / (count($statuses) - 1)) * 66.67) : 0 }}%;"></div>

                    <div class="flex justify-between items-start relative">
                        @foreach($statuses as $index => $status)
                            <div class="flex flex-col items-center" style="width: 33.33%;">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 transition-all
                                    {{ $index <= $currentIndex ? 'bg-secondary-500 border-secondary-500 text-white' : 'bg-white border-gray-300 text-gray-400' }}">
                                    @if($index < $currentIndex)
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @elseif($index === $currentIndex)
                                        <div class="w-3 h-3 bg-white rounded-full"></div>
                                    @else
                                        <span class="text-sm font-medium">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <span class="text-xs mt-2 text-center font-medium {{ $index <= $currentIndex ? 'text-secondary-600' : 'text-gray-400' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="px-6 pb-6">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-800">This appointment has been cancelled</p>
                        @if($appointment->cancellation_reason)
                            <p class="text-red-600 text-sm mt-1">Reason: {{ $appointment->cancellation_reason }}</p>
                        @endif
                        @if($appointment->cancelled_at)
                            <p class="text-red-500 text-xs mt-1">Cancelled on {{ $appointment->cancelled_at->format('M d, Y \a\t h:i A') }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Appointment Details -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Appointment Details
                </h2>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Date</p>
                            <p class="font-medium text-gray-800">{{ $appointment->appointment_date->format('l, F j, Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-secondary-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-lg font-bold text-secondary-600">#{{ $appointment->queue_number }}</span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Queue Number</p>
                            <p class="font-bold text-2xl text-secondary-600">#{{ $appointment->queue_number }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Estimated Time</p>
                            <p class="font-medium text-gray-800">{{ $appointment->estimated_start_time->format('h:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Duration</p>
                            <p class="font-medium text-gray-800">{{ $appointment->serviceType->duration_minutes }} minutes</p>
                        </div>
                    </div>
                </div>

                @if($appointment->reason_for_visit)
                    <div class="mt-5 pt-5 border-t border-gray-100">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Reason for Visit</p>
                                <p class="text-gray-800 mt-1">{{ $appointment->reason_for_visit }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Veterinarian -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Veterinarian
                </h2>
            </div>
            <div class="p-5">
                <div class="flex items-center gap-4">
                    @if($appointment->vet->veterinarianProfile && $appointment->vet->veterinarianProfile->profile_photo)
                        <img src="{{ asset('storage/' . $appointment->vet->veterinarianProfile->profile_photo) }}" alt="Dr. {{ $appointment->vet->name }}" class="w-16 h-16 rounded-xl object-cover border-2 border-secondary-200">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-secondary-100 flex items-center justify-center border-2 border-secondary-200">
                            <span class="text-2xl font-bold text-secondary-600">{{ substr($appointment->vet->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg">Dr. {{ $appointment->vet->name }}</h3>
                        <p class="text-secondary-600 font-medium">{{ $appointment->vet->veterinarianProfile?->specialization ?? 'General Veterinarian' }}</p>
                        @if($appointment->vet->veterinarianProfile?->slvc_registration_number)
                            <p class="text-gray-500 text-sm mt-1">
                                <span class="inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                    </svg>
                                    SLVC: {{ $appointment->vet->veterinarianProfile->slvc_registration_number }}
                                </span>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Pet Details -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    Pet Details
                </h2>
            </div>
            <div class="p-5">
                <div class="flex items-center gap-4">
                    @if($appointment->pet->photo)
                        <img src="{{ asset('storage/' . $appointment->pet->photo) }}" alt="{{ $appointment->pet->name }}" class="w-16 h-16 rounded-xl object-cover border-2 border-primary-200">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-primary-100 flex items-center justify-center border-2 border-primary-200">
                            @php
                                $species = strtolower($appointment->pet->species);
                            @endphp
                            @if($species === 'dog')
                                <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.25 6.087a7.5 7.5 0 00-9.75 4.163 7.5 7.5 0 004.163 9.75 7.5 7.5 0 009.75-4.163 7.5 7.5 0 00-4.163-9.75z"></path>
                                </svg>
                            @elseif($species === 'cat')
                                <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2C8.5 2 6 5 6 8c0 1.5.5 3 1 4l-2 6h2l1-2c1 .5 2.5 1 4 1s3-.5 4-1l1 2h2l-2-6c.5-1 1-2.5 1-4 0-3-2.5-6-6-6zm-2 7a1 1 0 110-2 1 1 0 010 2zm4 0a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            @endif
                        </div>
                    @endif
                    <div>
                        <h3 class="font-semibold text-gray-800 text-lg">{{ $appointment->pet->name }}</h3>
                        <p class="text-gray-600">
                            <span class="capitalize">{{ $appointment->pet->species }}</span>
                            @if($appointment->pet->breed)
                                <span class="text-gray-400 mx-1">•</span>
                                <span>{{ $appointment->pet->breed }}</span>
                            @endif
                        </p>
                        @if($appointment->pet->age)
                            <p class="text-gray-500 text-sm mt-1">{{ $appointment->pet->age }}</p>
                        @endif
                    </div>
                    <a href="{{ route('customer.pets.edit', $appointment->pet) }}" class="ml-auto inline-flex items-center px-3 py-1.5 text-secondary-600 bg-secondary-50 rounded-lg hover:bg-secondary-100 transition text-sm font-medium">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                        View Pet
                    </a>
                </div>
            </div>
        </div>

        <!-- Services Performed (if any) -->
        @if($appointment->services && $appointment->services->count() > 0)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                        Services Performed ({{ $appointment->services->count() }})
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($appointment->services as $service)
                        <div class="p-5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $service->serviceType->name }}</p>
                                    @if($service->notes)
                                        <p class="text-sm text-gray-500">{{ $service->notes }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-800">Rs. {{ number_format($service->subtotal, 2) }}</p>
                                @if($service->quantity > 1)
                                    <p class="text-sm text-gray-500">{{ $service->quantity }} × Rs. {{ number_format($service->unit_price, 2) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Prescriptions (if any) -->
        @if($appointment->prescriptions->count() > 0)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        Prescriptions ({{ $appointment->prescriptions->count() }})
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($appointment->prescriptions as $prescription)
                        <div class="p-5">
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $prescription->prescription_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $prescription->created_at->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    @switch($prescription->status)
                                        @case('draft') bg-gray-100 text-gray-700 @break
                                        @case('issued') bg-blue-100 text-blue-700 @break
                                        @case('partially_dispensed') bg-amber-100 text-amber-700 @break
                                        @case('dispensed') bg-green-100 text-green-700 @break
                                        @default bg-gray-100 text-gray-700
                                    @endswitch
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $prescription->status)) }}
                                </span>
                            </div>
                            @if($prescription->diagnosis)
                                <div class="bg-blue-50 rounded-lg p-3 mb-3">
                                    <p class="text-sm text-blue-800"><strong>Diagnosis:</strong> {{ $prescription->diagnosis }}</p>
                                </div>
                            @endif
                            @if($prescription->items && $prescription->items->count() > 0)
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Prescribed Medicines:</p>
                                    <ul class="space-y-1">
                                        @foreach($prescription->items as $item)
                                            <li class="text-sm text-gray-600 flex items-center gap-2">
                                                <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"></path>
                                                </svg>
                                                {{ $item->medicine_name }} - {{ $item->dosage }} ({{ $item->frequency }}, {{ $item->duration }})
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if($prescription->notes)
                                <p class="text-sm text-gray-600 mt-3"><strong>Notes:</strong> {{ $prescription->notes }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Vaccinations (if any) -->
        @if($appointment->vaccinations && $appointment->vaccinations->count() > 0)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        Vaccinations Administered
                    </h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($appointment->vaccinations as $vaccination)
                        <div class="p-5 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $vaccination->vaccine_name }}</p>
                                    <p class="text-sm text-gray-500">Administered: {{ $vaccination->date_administered->format('M d, Y') }}</p>
                                </div>
                            </div>
                            @if($vaccination->next_due_date)
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Next Due</p>
                                    <p class="font-medium text-amber-600">{{ $vaccination->next_due_date->format('M d, Y') }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Payment Summary -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Payment Summary
                </h2>
            </div>
            <div class="p-5">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Channeling Fee</span>
                        <span class="font-medium text-gray-800">Rs. {{ number_format($appointment->channeling_fee ?? 0, 2) }}</span>
                    </div>
                    @if($appointment->services_total > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Services Total</span>
                            <span class="font-medium text-gray-800">Rs. {{ number_format($appointment->services_total, 2) }}</span>
                        </div>
                    @endif
                    @if($appointment->medicines_total > 0)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Medicines Total</span>
                            <span class="font-medium text-gray-800">Rs. {{ number_format($appointment->medicines_total, 2) }}</span>
                        </div>
                    @endif
                    <div class="border-t border-gray-100 pt-3 flex justify-between">
                        <span class="font-semibold text-gray-800">Total</span>
                        <span class="text-xl font-bold text-primary-600">Rs. {{ number_format($appointment->grand_total ?? $appointment->total_amount ?? 0, 2) }}</span>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg {{ $appointment->payment_status === 'paid' ? 'bg-green-100' : 'bg-amber-100' }} flex items-center justify-center flex-shrink-0">
                            @if($appointment->payment_status === 'paid')
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @else
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Payment Status</p>
                            <p class="font-medium {{ $appointment->payment_status === 'paid' ? 'text-green-600' : 'text-amber-600' }}">{{ ucfirst($appointment->payment_status ?? 'Pending') }}</p>
                        </div>
                    </div>
                    @if($appointment->payment_method)
                        <div class="mt-3 flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            {{ ucfirst(str_replace('_', ' ', $appointment->payment_method)) }}
                        </div>
                    @endif
                    @if($appointment->payment_reference)
                        <p class="text-gray-500 text-xs mt-2">Ref: {{ $appointment->payment_reference }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Vet Review Section (if completed) -->
        @if($appointment->isCompleted())
            @php
                $vetReview = \App\Models\VetReview::where('appointment_id', $appointment->id)
                    ->where('customer_id', auth()->id())
                    ->first();
            @endphp
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                        </svg>
                        Your Review
                    </h2>
                </div>
                <div class="p-5">
                    @if($vetReview)
                        <div class="flex items-center mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $vetReview->rating ? 'text-amber-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endfor
                            <span class="text-sm text-gray-500 ml-2">{{ $vetReview->rating }}/5</span>
                        </div>
                        @if($vetReview->comment)
                            <p class="text-gray-600 text-sm">{{ $vetReview->comment }}</p>
                        @endif
                        <p class="text-gray-400 text-xs mt-2">Posted {{ $vetReview->created_at->diffForHumans() }}</p>

                        <!-- Vet Response -->
                        @if($vetReview->vet_response)
                            <div class="mt-3 p-3 bg-secondary-50 rounded-lg border-l-4 border-secondary-500">
                                <p class="text-xs text-secondary-600 font-medium mb-1">Response from Dr. {{ $appointment->vet->name ?? 'Veterinarian' }}:</p>
                                <p class="text-sm text-gray-700">{{ $vetReview->vet_response }}</p>
                            </div>
                        @endif

                        <!-- Edit/Delete Actions -->
                        @if($vetReview->canBeEdited())
                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('customer.vet-reviews.edit', $vetReview) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit Review
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            </div>
                            <p class="text-gray-500 text-sm mb-4">Share your experience with Dr. {{ $appointment->vet->name ?? 'Veterinarian' }}</p>
                            <a href="{{ route('customer.vet-reviews.create', ['appointment_id' => $appointment->id]) }}" class="inline-flex items-center px-4 py-2 bg-secondary-500 text-white rounded-lg hover:bg-secondary-600 transition font-medium text-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Write a Review
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="space-y-3">
                @if($appointment->canBeCancelled())
                    <a href="{{ route('customer.appointments.cancel', $appointment) }}"
                       class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-medium text-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancel Appointment
                    </a>
                @endif
                <a href="{{ route('customer.appointments.index') }}"
                   class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium text-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Appointments
                </a>
                <a href="{{ route('booking.services') }}"
                   class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-medium text-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Book Another Appointment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
