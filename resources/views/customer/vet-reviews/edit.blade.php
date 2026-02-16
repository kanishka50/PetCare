@extends('layouts.customer')

@section('title', 'Edit Vet Review')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.vet-reviews.index') }}" class="text-gray-500 hover:text-secondary-600">My Vet Reviews</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">Edit Review</span></li>
    </ol>
</nav>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Your Review</h1>
    <p class="text-gray-500 mt-1">Update your review for Dr. {{ $vetReview->vet->name ?? 'Veterinarian' }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Vet Info & Delete -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Vet Info Card -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Veterinarian Information</h3>
            <div class="flex flex-col items-center text-center">
                @if($vetReview->vet && $vetReview->vet->avatar)
                    <img src="{{ asset('storage/' . $vetReview->vet->avatar) }}"
                         alt="Dr. {{ $vetReview->vet->name }}"
                         class="w-24 h-24 object-cover rounded-full border-2 border-secondary-200 mb-3">
                @else
                    <div class="w-24 h-24 bg-secondary-100 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-12 h-12 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                @endif
                <h2 class="font-semibold text-gray-800 text-lg">
                    @if($vetReview->vet)
                        Dr. {{ $vetReview->vet->name }}
                    @else
                        <span class="text-gray-400">Veterinarian no longer available</span>
                    @endif
                </h2>
                @if($vetReview->appointment)
                    <div class="mt-3 text-left w-full space-y-2">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                            </svg>
                            <span>{{ $vetReview->appointment->appointment_number }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span>{{ $vetReview->appointment->appointment_date->format('M d, Y') }}</span>
                        </div>
                        @if($vetReview->appointment->pet)
                            <div class="flex items-center gap-2 text-sm text-secondary-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                <span>{{ $vetReview->appointment->pet->name }}</span>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Edit Notice -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="text-amber-800 font-medium text-sm">Edit Window</p>
                    <p class="text-amber-700 text-sm mt-1">
                        Editable until {{ $vetReview->created_at->addDays(7)->format('M d, Y') }}
                    </p>
                    @php
                        $daysLeft = floor(now()->diffInDays($vetReview->created_at->addDays(7), false));
                    @endphp
                    @if($daysLeft > 0)
                        <p class="text-amber-600 text-xs mt-1">({{ $daysLeft }} {{ Str::plural('day', $daysLeft) }} left)</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Delete Option -->
        <div class="bg-red-50 border border-red-100 rounded-xl p-4">
            <h3 class="font-medium text-red-800 text-sm mb-1">Delete this review?</h3>
            <p class="text-xs text-red-600 mb-3">This action cannot be undone.</p>
            <form action="{{ route('customer.vet-reviews.destroy', $vetReview) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this review?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition text-sm">
                    Delete Review
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column - Review Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">Update Your Review</h3>
            </div>
            <div class="p-6">
                <form action="{{ route('customer.vet-reviews.update', $vetReview) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Rating -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Your Rating <span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-2" x-data="{ rating: {{ old('rating', $vetReview->rating) }}, hover: 0 }">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        @click="rating = {{ $i }}"
                                        @mouseenter="hover = {{ $i }}"
                                        @mouseleave="hover = 0"
                                        class="focus:outline-none transition-transform hover:scale-110">
                                    <svg class="w-10 h-10 transition-colors"
                                         :class="(hover >= {{ $i }} || rating >= {{ $i }}) ? 'text-amber-400' : 'text-gray-200'"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                </button>
                            @endfor
                            <input type="hidden" name="rating" x-model="rating">
                            <span class="ml-3 text-sm text-gray-600 font-medium" x-show="rating > 0">
                                <span x-show="rating === 1">Poor</span>
                                <span x-show="rating === 2">Fair</span>
                                <span x-show="rating === 3">Good</span>
                                <span x-show="rating === 4">Very Good</span>
                                <span x-show="rating === 5">Excellent</span>
                            </span>
                        </div>
                        @error('rating')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Review Comment -->
                    <div class="mb-6">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                        <textarea name="comment"
                                  id="comment"
                                  rows="6"
                                  placeholder="Share your experience with this veterinarian. How was the consultation? Was the vet caring and professional?"
                                  maxlength="1000"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500 transition resize-none @error('comment') border-red-500 @enderror">{{ old('comment', $vetReview->comment) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Maximum 1000 characters</p>
                        @error('comment')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-4 pt-4 border-t border-gray-100">
                        <button type="submit"
                                class="flex-1 px-6 py-3 bg-secondary-500 text-white font-semibold rounded-lg hover:bg-secondary-600 transition">
                            Update Review
                        </button>
                        <a href="{{ route('customer.vet-reviews.index') }}"
                           class="px-6 py-3 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
