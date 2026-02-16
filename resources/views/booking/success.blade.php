@extends('layouts.shop')

@section('title', 'Booking Confirmed')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Success Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-600 mb-2">Booking Confirmed</h1>
        <p class="text-gray-400 text-sm">Your appointment has been successfully scheduled</p>
    </div>

    <!-- Appointment Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <!-- Appointment Number Header -->
        <div class="bg-gray-900 px-6 py-5 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Appointment No.</p>
            <p class="text-xl font-semibold text-white tracking-wide">{{ $appointment->appointment_number }}</p>
        </div>

        <!-- Queue Badge -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Queue Number</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $appointment->queue_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Estimated Time</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $appointment->estimated_start_time->format('h:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="px-6 py-5 space-y-4">
            <!-- Date -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Date</span>
                <span class="font-medium text-gray-900">{{ $appointment->appointment_date->format('l, M j, Y') }}</span>
            </div>

            <!-- Service -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Service</span>
                <span class="font-medium text-gray-900">{{ $appointment->serviceType->name }}</span>
            </div>

            <!-- Veterinarian -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Veterinarian</span>
                <span class="font-medium text-gray-900">Dr. {{ $appointment->vet->name }}</span>
            </div>

            <!-- Pet -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Pet</span>
                <span class="font-medium text-gray-900">{{ $appointment->pet->name }}</span>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200"></div>

        <!-- Fee Summary -->
        <div class="px-6 py-5 space-y-3">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Service Fee</span>
                <span class="text-gray-700">Rs. {{ number_format($appointment->consultation_fee, 2) }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Channeling Fee</span>
                <span class="text-gray-700">Rs. {{ number_format($appointment->channeling_fee, 2) }}</span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                <span class="font-semibold text-gray-900">Total Amount</span>
                <span class="font-bold text-lg text-gray-900">Rs. {{ number_format($appointment->total_amount, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="space-y-3">
        <a href="{{ route('customer.appointments.show', $appointment) }}"
           class="block w-full text-center px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-medium">
            View Appointment
        </a>
        <a href="{{ route('customer.appointments.index') }}"
           class="block w-full text-center px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
            My Appointments
        </a>
    </div>
</div>
@endsection
