@extends('layouts.customer')

@section('title', 'Write Vet Review')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.appointments.index') }}" class="text-gray-500 hover:text-primary-600">My Appointments</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">Write Review</span></li>
    </ol>
</nav>

<div class="max-w-xl mx-auto">
    <!-- Page Header -->
    <div class="text-center mb-6">
        <h1 class="text-xl font-bold text-gray-800">Review Your Veterinarian</h1>
        <p class="text-gray-500 text-sm mt-1">Share your experience with Dr. {{ $appointment->vet->name ?? 'Veterinarian' }}</p>
    </div>

    <!-- Vet Info Card -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-5">
        <div class="flex gap-3">
            @if($appointment->vet && $appointment->vet->avatar)
                <img src="{{ asset('storage/' . $appointment->vet->avatar) }}"
                     alt="Dr. {{ $appointment->vet->name }}"
                     class="w-16 h-16 object-cover rounded-full flex-shrink-0 border-2 border-secondary-200">
            @else
                <div class="w-16 h-16 bg-secondary-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
            @endif
            <div class="flex-1 min-w-0">
                <h2 class="font-semibold text-gray-800">
                    @if($appointment->vet)
                        Dr. {{ $appointment->vet->name }}
                    @else
                        <span class="text-gray-400">Veterinarian not available</span>
                    @endif
                </h2>
                <p class="text-xs text-gray-500 mt-1">Appointment: {{ $appointment->appointment_number }}</p>
                <p class="text-xs text-gray-500">{{ $appointment->appointment_date->format('M d, Y') }}</p>
                @if($appointment->pet)
                    <p class="text-xs text-secondary-600 mt-1">Pet: {{ $appointment->pet->name }}</p>
                @endif
            </div>
        </div>

        <!-- Services Performed -->
        @if($appointment->services->count() > 0)
            <div class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-500 mb-1">Services Performed:</p>
                <div class="flex flex-wrap gap-1">
                    @foreach($appointment->services as $service)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-secondary-50 text-secondary-700">
                            {{ $service->serviceType->name ?? 'Service' }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Review Form -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-5">
            <form action="{{ route('customer.vet-reviews.store') }}" method="POST">
                @csrf
                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                <!-- Rating -->
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Your Rating <span class="text-red-500">*</span></label>
                    <div class="flex items-center gap-1" x-data="{ rating: {{ old('rating', 0) }}, hover: 0 }">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button"
                                    @click="rating = {{ $i }}"
                                    @mouseenter="hover = {{ $i }}"
                                    @mouseleave="hover = 0"
                                    class="focus:outline-none transition-transform hover:scale-110">
                                <svg class="w-8 h-8 transition-colors"
                                     :class="(hover >= {{ $i }} || rating >= {{ $i }}) ? 'text-amber-400' : 'text-gray-200'"
                                     fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            </button>
                        @endfor
                        <input type="hidden" name="rating" x-model="rating">
                        <span class="ml-2 text-sm text-gray-500" x-show="rating > 0">
                            <span x-show="rating === 1">Poor</span>
                            <span x-show="rating === 2">Fair</span>
                            <span x-show="rating === 3">Good</span>
                            <span x-show="rating === 4">Very Good</span>
                            <span x-show="rating === 5">Excellent</span>
                        </span>
                    </div>
                    @error('rating')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Review Comment -->
                <div class="mb-5">
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                    <textarea name="comment"
                              id="comment"
                              rows="4"
                              placeholder="Share your experience with the veterinarian. How was the consultation? Was the vet caring and professional?"
                              maxlength="1000"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500 transition resize-none text-sm @error('comment') border-red-500 @enderror">{{ old('comment') }}</textarea>
                    @error('comment')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 bg-secondary-500 text-white font-semibold rounded-lg hover:bg-secondary-600 transition text-sm">
                        Submit Review
                    </button>
                    <a href="{{ route('customer.appointments.show', $appointment) }}"
                       class="px-4 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition text-center text-sm">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
