@extends('layouts.shop')

@section('title', 'Confirm Appointment')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header with Back Link -->
    <div class="mb-8 relative">
        <!-- Back Link - Absolute positioned on left -->
        <a href="{{ route('booking.schedule', ['vet' => $vet->id]) }}" class="absolute left-0 top-1 inline-flex items-center text-gray-500 hover:text-gray-700 text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back
        </a>

        <!-- Centered Title -->
        <div class="text-center">
            <h1 class="text-3xl font-heading font-bold text-gray-600">Confirm Your Appointment</h1>
            <p class="mt-2 text-gray-500">Please review your booking details before confirming.</p>
        </div>
    </div>

    <!-- Booking Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-center">
            <div class="flex items-center">
                <!-- Step 1-3: Completed -->
                @for($i = 1; $i <= 3; $i++)
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
                @if($i < 4)
                <div class="w-16 md:w-24 h-0.5 {{ $i < 4 ? 'bg-green-500' : 'bg-gray-300' }} mx-4"></div>
                @endif
                @endfor

                <!-- Step 4: Confirm (Active) -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center font-semibold text-sm">
                        4
                    </div>
                    <span class="ml-2 text-sm font-medium text-primary-600 hidden sm:inline">Confirm</span>
                </div>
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

    <!-- Booking Summary -->
    <div class="max-w-2xl mx-auto mb-8">
        <div class="bg-white border border-secondary-200 p-6">
            <!-- Queue Highlight -->
            <div class="text-center mb-6 pb-6 border-b border-secondary-100">
                <p class="text-secondary-600 text-sm mb-1">Queue Number</p>
                <p class="text-4xl font-bold text-secondary-600">{{ $queueData['queue_number'] }}</p>
                <p class="text-secondary-500 text-sm mt-1">{{ $queueData['estimated_start_time']->format('h:i A') }}</p>
            </div>

            <!-- Details -->
            <div class="space-y-4 mb-6">
                <div class="flex justify-between">
                    <span class="text-gray-500">Service</span>
                    <span class="text-gray-800 font-medium">{{ $service->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Veterinarian</span>
                    <span class="text-gray-800 font-medium">Dr. {{ $vet->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Date</span>
                    <span class="text-gray-800 font-medium">{{ $date->format('l, M j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Pet</span>
                    <span class="text-gray-800 font-medium">{{ $pet->name }}</span>
                </div>
                @if($booking['reason_for_visit'])
                <div>
                    <span class="text-gray-500 block mb-1">Reason for Visit</span>
                    <p class="text-gray-700 text-sm">{{ $booking['reason_for_visit'] }}</p>
                </div>
                @endif
            </div>

            <!-- Fees -->
            <div class="bg-secondary-50 p-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-secondary-600">Service Fee</span>
                    <span class="text-secondary-700">Rs. {{ number_format($fees['consultation_fee'], 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-secondary-600">Channeling Fee</span>
                    <span class="text-secondary-700">Rs. {{ number_format($fees['channeling_fee'], 2) }}</span>
                </div>
                <div class="flex justify-between pt-2">
                    <span class="text-secondary-700 font-semibold">Total</span>
                    <span class="text-secondary-700 font-bold text-lg">Rs. {{ number_format($fees['total_amount'], 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Notice -->
        <p class="text-center text-gray-400 text-sm mt-4">Payment will be collected at the clinic. We accept Cash, Card, and Bank Transfer.</p>
    </div>

    <!-- Action Button -->
    <form action="{{ route('booking.store') }}" method="POST">
        @csrf

        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center px-8 py-3 bg-primary-500 text-white font-semibold hover:bg-primary-600 transition">
                Confirm Booking
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </button>
        </div>
    </form>
</div>
@endsection
