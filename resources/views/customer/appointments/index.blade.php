@extends('layouts.customer')

@section('title', 'My Appointments')

@section('content')
<!-- Header -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">My Appointments</h1>
        <p class="text-gray-600 mt-1">View and manage your veterinary appointments</p>
    </div>
    <a href="{{ route('booking.services') }}" class="inline-flex items-center bg-primary-500 text-white px-4 py-2 rounded-lg hover:bg-primary-600 transition font-medium text-sm">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Book Appointment
    </a>
</div>

<!-- Search and Filters Card -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <!-- Search Bar -->
    <form method="GET" action="{{ route('customer.appointments.index') }}" class="mb-4">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by appointment number, pet name, or vet..."
                   class="w-full pl-10 pr-24 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <div class="absolute right-2 top-1.5 flex gap-1">
                @if(request('search'))
                    <a href="{{ route('customer.appointments.index', request('status') ? ['status' => request('status')] : []) }}"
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

    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap gap-2">
        @php
            $counts = [
                'all' => $appointments->total(),
                'upcoming' => \App\Models\Appointment::where('customer_id', auth()->id())->where('appointment_date', '>=', now()->toDateString())->whereIn('status', ['booked', 'pending_payment'])->count(),
                'booked' => \App\Models\Appointment::where('customer_id', auth()->id())->where('status', 'booked')->count(),
                'pending_payment' => \App\Models\Appointment::where('customer_id', auth()->id())->where('status', 'pending_payment')->count(),
                'completed' => \App\Models\Appointment::where('customer_id', auth()->id())->where('status', 'completed')->count(),
                'cancelled' => \App\Models\Appointment::where('customer_id', auth()->id())->where('status', 'cancelled')->count(),
            ];
        @endphp

        <a href="{{ route('customer.appointments.index') }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            All
            <span class="ml-1 {{ !request('status') ? 'text-primary-100' : 'text-gray-400' }}">({{ $counts['all'] }})</span>
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'upcoming']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'upcoming' ? 'bg-secondary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Upcoming
            <span class="ml-1 {{ request('status') === 'upcoming' ? 'text-secondary-100' : 'text-gray-400' }}">({{ $counts['upcoming'] }})</span>
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'booked']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'booked' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Booked
            <span class="ml-1 {{ request('status') === 'booked' ? 'text-blue-100' : 'text-gray-400' }}">({{ $counts['booked'] }})</span>
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'pending_payment']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'pending_payment' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Pending Payment
            <span class="ml-1 {{ request('status') === 'pending_payment' ? 'text-amber-100' : 'text-gray-400' }}">({{ $counts['pending_payment'] }})</span>
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'completed']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'completed' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Completed
            <span class="ml-1 {{ request('status') === 'completed' ? 'text-green-100' : 'text-gray-400' }}">({{ $counts['completed'] }})</span>
        </a>
        <a href="{{ route('customer.appointments.index', ['status' => 'cancelled']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'cancelled' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Cancelled
            <span class="ml-1 {{ request('status') === 'cancelled' ? 'text-red-100' : 'text-gray-400' }}">({{ $counts['cancelled'] }})</span>
        </a>
    </div>
</div>

<!-- Appointments List -->
@if($appointments->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No Appointments Found</h3>
        <p class="text-gray-500 mb-6">
            @if(request('status') || request('search'))
                No appointments match your current filters.
            @else
                You haven't booked any appointments yet.
            @endif
        </p>
        <a href="{{ route('booking.services') }}" class="inline-flex items-center bg-primary-500 text-white px-6 py-2.5 rounded-lg hover:bg-primary-600 transition font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Book Your First Appointment
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($appointments as $appointment)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-5">
                    <!-- Appointment Header Row -->
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                        <div class="flex items-center gap-4">
                            <!-- Date Block -->
                            <div class="w-16 h-16 rounded-xl flex flex-col items-center justify-center flex-shrink-0
                                @if($appointment->appointment_date->isToday())
                                    bg-primary-500 text-white
                                @elseif($appointment->appointment_date->isFuture())
                                    bg-secondary-100 text-secondary-700
                                @else
                                    bg-gray-100 text-gray-600
                                @endif
                            ">
                                <span class="text-2xl font-bold leading-none">{{ $appointment->appointment_date->format('d') }}</span>
                                <span class="text-xs uppercase font-medium">{{ $appointment->appointment_date->format('M') }}</span>
                            </div>

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-semibold text-gray-800">{{ $appointment->appointment_number }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        @switch($appointment->status)
                                            @case('booked')
                                                bg-blue-100 text-blue-700
                                                @break
                                            @case('pending_payment')
                                                bg-amber-100 text-amber-700
                                                @break
                                            @case('completed')
                                                bg-green-100 text-green-700
                                                @break
                                            @case('cancelled')
                                                bg-red-100 text-red-700
                                                @break
                                            @default
                                                bg-gray-100 text-gray-700
                                        @endswitch
                                    ">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                    </span>
                                    @if($appointment->appointment_date->isToday())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-700">
                                            Today
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    {{ $appointment->appointment_date->format('l, F j, Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-800">Rs. {{ number_format($appointment->grand_total ?? ($appointment->consultation_fee + $appointment->channeling_fee), 2) }}</p>
                            <p class="text-sm text-gray-500">Queue #{{ $appointment->queue_number }}</p>
                        </div>
                    </div>

                    <!-- Appointment Details Summary -->
                    <div class="bg-gray-50 rounded-lg p-3 mb-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                            <!-- Service -->
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-xs">Service</p>
                                    <p class="font-medium text-gray-800">{{ $appointment->serviceType->name ?? 'Consultation' }}</p>
                                </div>
                            </div>

                            <!-- Veterinarian -->
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-secondary-100 text-secondary-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-xs">Veterinarian</p>
                                    <p class="font-medium text-gray-800">Dr. {{ $appointment->vet->name ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <!-- Pet -->
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-500 text-xs">Pet</p>
                                    <p class="font-medium text-gray-800">{{ $appointment->pet->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Footer -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <!-- Time -->
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Est. {{ $appointment->estimated_start_time ? $appointment->estimated_start_time->format('h:i A') : 'TBD' }}
                            </span>

                            <!-- Payment Status -->
                            @if($appointment->payment_status === 'paid')
                                <span class="flex items-center gap-1 text-green-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Paid
                                </span>
                            @elseif($appointment->status !== 'cancelled')
                                <span class="flex items-center gap-1 text-amber-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Pay at Clinic
                                </span>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            @if($appointment->canBeCancelled())
                                <a href="{{ route('customer.appointments.cancel', $appointment) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                                    Cancel
                                </a>
                            @endif

                            <a href="{{ route('customer.appointments.show', $appointment) }}"
                               class="inline-flex items-center px-4 py-1.5 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition text-sm font-medium">
                                View Details
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($appointments->hasPages())
        <div class="mt-6">
            {{ $appointments->links() }}
        </div>
    @endif
@endif
@endsection
