@extends('layouts.shop')

@section('title', 'Select Veterinarian - Book Appointment')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header with Back Link -->
    <div class="mb-8 relative">
        <!-- Back Link - Absolute positioned on left -->
        <a href="{{ route('booking.services') }}" class="absolute left-0 top-1 inline-flex items-center text-gray-500 hover:text-gray-700 text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back
        </a>

        <!-- Centered Title -->
        <div class="text-center">
            <h1 class="text-3xl font-heading font-bold text-gray-600">Select a Veterinarian</h1>
            <p class="mt-2 text-gray-500">Choose a veterinarian for your <span class="font-medium text-secondary-600">{{ $service->name }}</span> appointment.</p>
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

                <!-- Step 2: Vet (Active) -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center font-semibold text-sm">
                        2
                    </div>
                    <span class="ml-2 text-sm font-medium text-primary-600 hidden sm:inline">Select Vet</span>
                </div>

                <!-- Connector -->
                <div class="w-16 md:w-24 h-0.5 bg-gray-300 mx-4"></div>

                <!-- Step 3: Schedule -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold text-sm">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium text-gray-500 hidden sm:inline">Date & Pet</span>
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

    <!-- Selected Service Summary -->
    <div class="max-w-2xl mx-auto mb-8">
        <div class="flex items-center justify-between p-4 bg-secondary-50 rounded-lg">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-secondary-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-secondary-600">Selected Service</p>
                    <p class="font-semibold text-secondary-800">{{ $service->name }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-secondary-600">Service Fee</p>
                <p class="font-bold text-secondary-800">Rs. {{ number_format($service->fee, 2) }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Vets Grid -->
    @if($vets->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($vets as $vet)
                <div class="group">
                    @auth
                        <a href="{{ route('booking.schedule', ['vet' => $vet->id]) }}" class="block">
                    @else
                        <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="block">
                    @endauth
                        <div class="relative overflow-hidden bg-gradient-to-br from-white to-gray-50 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.08)] hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.12)] transition-shadow duration-300">
                            <!-- Vet Photo -->
                            <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center">
                                @if($vet->veterinarianProfile?->profile_photo)
                                    <img src="{{ asset('storage/' . $vet->veterinarianProfile->profile_photo) }}"
                                         alt="Dr. {{ $vet->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-5xl font-heading font-bold text-gray-200">{{ substr($vet->name, 0, 1) }}</span>
                                @endif
                            </div>

                            <!-- Select button on hover - centered over image -->
                            <div class="absolute inset-0 h-48 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <span class="bg-primary-500 text-white px-8 py-3 font-medium text-base shadow-lg hover:bg-primary-600 transition">
                                    Select
                                </span>
                            </div>

                            <!-- Vet Details -->
                            <div class="p-5">
                                <h3 class="font-heading font-semibold text-dark mb-1">Dr. {{ $vet->name }}</h3>
                                <p class="text-secondary-600 text-sm mb-2">
                                    {{ $vet->veterinarianProfile?->specialization ?? 'General Veterinarian' }}
                                </p>

                                <!-- Rating Display -->
                                @if($vet->reviews_count > 0)
                                    <div class="flex items-center gap-1 mb-2">
                                        <div class="flex items-center">
                                            @php $avgRating = round($vet->reviews_avg, 1); @endphp
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">{{ number_format($avgRating, 1) }}</span>
                                        <span class="text-xs text-gray-400">({{ $vet->reviews_count }} {{ Str::plural('review', $vet->reviews_count) }})</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-1 mb-2">
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 text-gray-200" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-gray-400">No reviews yet</span>
                                    </div>
                                @endif

                                @if($vet->veterinarianProfile?->qualifications)
                                    <p class="text-gray-400 text-xs mb-3 line-clamp-1">{{ $vet->veterinarianProfile->qualifications }}</p>
                                @endif

                                <!-- Working Days -->
                                @if($vet->vetSchedules && $vet->vetSchedules->where('is_working', true)->count() > 0)
                                    <div class="flex flex-wrap gap-1">
                                        @php
                                            $days = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
                                            $workingDays = $vet->vetSchedules->where('is_working', true)->pluck('day_of_week')->toArray();
                                        @endphp
                                        @foreach($days as $index => $day)
                                            <span class="text-xs w-6 h-6 flex items-center justify-center rounded-full {{ in_array($index, $workingDays) ? 'bg-secondary-100 text-secondary-700' : 'bg-gray-100 text-gray-300' }}">
                                                {{ $day }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16 bg-white rounded-xl shadow-sm">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No veterinarians available</h3>
            <p class="text-gray-500 mb-4">
                There are no veterinarians offering this service at the moment.
            </p>
            <a href="{{ route('booking.services') }}" class="inline-flex items-center text-primary-500 hover:text-primary-600 font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Choose a different service
            </a>
        </div>
    @endif

</div>
@endsection
