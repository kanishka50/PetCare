@extends('layouts.customer')

@section('title', 'Cancel Appointment')

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('customer.dashboard') }}" class="text-gray-500 hover:text-blue-600">Dashboard</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><a href="{{ route('customer.appointments.index') }}" class="text-gray-500 hover:text-blue-600">Appointments</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><span class="text-gray-800 font-medium">Cancel</span></li>
            </ol>
        </nav>

        <div class="bg-white rounded-xl shadow-sm p-8">
            <!-- Warning Icon -->
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Cancel Appointment?</h1>
                <p class="text-gray-600">Are you sure you want to cancel this appointment?</p>
            </div>

            <!-- Appointment Details -->
            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Appointment Number</p>
                        <p class="font-medium text-gray-800">{{ $appointment->appointment_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="font-medium text-gray-800">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Service</p>
                        <p class="font-medium text-gray-800">{{ $appointment->serviceType->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Veterinarian</p>
                        <p class="font-medium text-gray-800">Dr. {{ $appointment->vet->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Pet</p>
                        <p class="font-medium text-gray-800">{{ $appointment->pet->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Queue Number</p>
                        <p class="font-medium text-gray-800">#{{ $appointment->queue_number }}</p>
                    </div>
                </div>
            </div>

            <!-- Refund Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <h3 class="font-medium text-blue-800 mb-2">Refund Policy</h3>
                <p class="text-blue-700 text-sm">
                    @if($appointment->payment_status === 'paid')
                        Since you have already paid for this appointment, a refund will be processed within 5-7 business days after cancellation.
                    @else
                        No payment has been made for this appointment. You can cancel without any charges.
                    @endif
                </p>
            </div>

            <!-- Cancellation Form -->
            <form action="{{ route('customer.appointments.cancel.store', $appointment) }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 mb-2">
                        Reason for Cancellation (Optional)
                    </label>
                    <textarea name="cancellation_reason" id="cancellation_reason" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-red-500 focus:border-red-500"
                        placeholder="Please let us know why you're cancelling...">{{ old('cancellation_reason') }}</textarea>
                    @error('cancellation_reason')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition font-semibold">
                        Yes, Cancel Appointment
                    </button>
                    <a href="{{ route('customer.appointments.show', $appointment) }}" class="flex-1 text-center bg-gray-100 text-gray-700 py-3 rounded-lg hover:bg-gray-200 transition font-semibold">
                        Keep Appointment
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
