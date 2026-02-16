@extends('layouts.customer')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
    <h1 class="text-2xl font-heading font-bold text-dark">Welcome back, {{ Auth::user()->name }}!</h1>
    <p class="mt-1 text-sm text-gray-600">Here's what's happening with your account today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
    <a href="{{ route('customer.orders.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-primary-100 text-primary-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <p class="text-2xl font-bold text-dark">{{ $stats['total_orders'] }}</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('customer.orders.index', ['status' => 'pending']) }}" class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-accent-100 text-accent-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                    <p class="text-2xl font-bold text-dark">{{ $stats['pending_orders'] }}</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('customer.pets.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-pink-100 text-pink-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">My Pets</p>
                    <p class="text-2xl font-bold text-dark">{{ $stats['total_pets'] }}</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('customer.appointments.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-secondary-100 text-secondary-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Upcoming Appointments</p>
                    <p class="text-2xl font-bold text-dark">{{ $stats['upcoming_appointments'] }}</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('customer.addresses.index') }}" class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500">Saved Addresses</p>
                    <p class="text-2xl font-bold text-dark">{{ $stats['saved_addresses'] }}</p>
                </div>
            </div>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-heading font-semibold text-dark">Recent Orders</h2>
                <a href="{{ route('customer.orders.index') }}" class="text-sm text-primary-500 hover:text-primary-600">View all</a>
            </div>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentOrders as $order)
                <a href="{{ route('customer.orders.show', $order) }}" class="block p-6 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-dark">Order #{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-dark">Rs. {{ number_format($order->total_amount, 2) }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $order->status === 'delivered' ? 'bg-green-100 text-green-800' :
                                   ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                   ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <p class="mt-2">No orders yet</p>
                    <a href="{{ route('home') }}" class="mt-2 inline-block text-primary-500 hover:text-primary-600">Start shopping</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-heading font-semibold text-dark">Upcoming Appointments</h2>
                <a href="{{ route('customer.appointments.index') }}" class="text-sm text-primary-500 hover:text-primary-600">View all</a>
            </div>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($upcomingAppointments as $appointment)
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-dark">{{ $appointment->serviceType->name ?? 'Consultation' }}</p>
                            <p class="text-sm text-gray-500">Dr. {{ $appointment->vet->name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500">Pet: {{ $appointment->pet->name ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-dark">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-500">{{ $appointment->estimated_start_time ? $appointment->estimated_start_time->format('h:i A') : 'TBD' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-gray-500">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="mt-2">No upcoming appointments</p>
                    <a href="{{ route('booking.services') }}" class="mt-2 inline-block text-primary-500 hover:text-primary-600">Book an appointment</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
