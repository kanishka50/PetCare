@extends('layouts.shop')

@section('title', 'Book Appointment - Our Services')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-heading font-bold text-gray-600">Book an Appointment</h1>
        <p class="mt-2 text-gray-500">Choose a service to get started with your appointment booking.</p>
    </div>

    <!-- Booking Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-center">
            <div class="flex items-center">
                <!-- Step 1: Service -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center font-semibold text-sm">
                        1
                    </div>
                    <span class="ml-2 text-sm font-medium text-primary-600">Select Service</span>
                </div>

                <!-- Connector -->
                <div class="w-16 md:w-24 h-0.5 bg-gray-300 mx-4"></div>

                <!-- Step 2: Vet -->
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center font-semibold text-sm">
                        2
                    </div>
                    <span class="ml-2 text-sm font-medium text-gray-500 hidden sm:inline">Select Vet</span>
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

    <!-- Search -->
    <div class="mb-8">
        <form action="{{ route('booking.services') }}" method="GET" class="max-w-md">
            <div class="relative">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search services..."
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                @if(request('search'))
                    <a href="{{ route('booking.services') }}" class="absolute right-3 top-3.5 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Flash Messages -->
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Services Grid -->
    @if($services->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($services as $service)
                <div class="group">
                    <a href="{{ route('booking.vets', ['service' => $service->id]) }}" class="block">
                        <div class="relative overflow-hidden bg-gradient-to-br from-white to-gray-50 border border-gray-100 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.08)] hover:shadow-[0_8px_30px_-4px_rgba(0,0,0,0.12)] transition-shadow duration-300 p-5">
                            <!-- Paw Pattern Background -->
                            <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><path fill=%22%23000%22 d=%22M45 25c0 5.5-4.5 10-10 10s-10-4.5-10-10 4.5-10 10-10 10 4.5 10 10zm30 0c0 5.5-4.5 10-10 10s-10-4.5-10-10 4.5-10 10-10 10 4.5 10 10zm-45 20c0 4.4-3.6 8-8 8s-8-3.6-8-8 3.6-8 8-8 8 3.6 8 8zm60 0c0 4.4-3.6 8-8 8s-8-3.6-8-8 3.6-8 8-8 8 3.6 8 8zm-30 15c0 11-9 20-20 20s-20-9-20-20c0-8.3 5-15.4 12.2-18.5 2.3-1 4.9-1.5 7.8-1.5s5.5.5 7.8 1.5C67 44.6 72 51.7 72 60z%22/></svg>'); background-size: 60px 60px;"></div>

                            <!-- Service Name -->
                            <h3 class="relative font-heading font-semibold text-dark mb-2 line-clamp-1">
                                {{ $service->name }}
                            </h3>

                            <!-- Description -->
                            @if($service->description)
                                <p class="relative text-gray-500 text-sm mb-3 line-clamp-2">{{ $service->description }}</p>
                            @endif

                            <!-- Duration -->
                            <p class="relative text-sm text-gray-400 mb-2">{{ $service->duration_formatted }}</p>

                            <!-- Price -->
                            <p class="relative text-lg font-bold text-primary-500">Rs. {{ number_format($service->fee, 2) }}</p>

                            <!-- Book button on hover - centered -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <span class="bg-primary-500 text-white px-8 py-3 font-medium text-base shadow-lg hover:bg-primary-600 transition">
                                    Book
                                </span>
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No services found</h3>
            <p class="text-gray-500 mb-4">
                @if(request('search'))
                    No services match your search "{{ request('search') }}".
                @else
                    There are no services available at the moment.
                @endif
            </p>
            @if(request('search'))
                <a href="{{ route('booking.services') }}" class="text-primary-500 hover:text-primary-600 font-medium">
                    Clear search
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
