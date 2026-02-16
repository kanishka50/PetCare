@extends('layouts.customer')

@section('title', 'Edit Review')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.reviews.index') }}" class="text-gray-500 hover:text-primary-600">My Reviews</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">Edit Review</span></li>
    </ol>
</nav>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Your Review</h1>
    <p class="text-gray-500 mt-1">Update your review for this product</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Product Info & Delete -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Product Info Card -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Product Information</h3>
            <div class="flex flex-col items-center text-center">
                @if($review->product && $review->product->image)
                    <img src="{{ asset('storage/' . $review->product->image) }}"
                         alt="{{ $review->product->name }}"
                         class="w-24 h-24 object-cover rounded-lg border border-gray-200 mb-3">
                @else
                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <h2 class="font-semibold text-gray-800">
                    @if($review->product)
                        {{ $review->product->name }}
                    @else
                        <span class="text-gray-400">Product no longer available</span>
                    @endif
                </h2>
                @if($review->order)
                    <p class="text-xs text-gray-500 mt-1">Order: {{ $review->order->order_number }}</p>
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
                        Editable until {{ $review->created_at->addDays(7)->format('M d, Y') }}
                    </p>
                    @php
                        $daysLeft = floor(now()->diffInDays($review->created_at->addDays(7), false));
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
            <form action="{{ route('customer.reviews.destroy', $review) }}" method="POST"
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
                <form action="{{ route('customer.reviews.update', $review) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Rating -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Your Rating <span class="text-red-500">*</span></label>
                        <div class="flex items-center gap-2" x-data="{ rating: {{ old('rating', $review->rating) }}, hover: 0 }">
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

                    <!-- Review Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Review Title</label>
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $review->title) }}"
                               placeholder="Summarize your experience in a few words"
                               maxlength="100"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Review Comment -->
                    <div class="mb-6">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Your Review</label>
                        <textarea name="comment"
                                  id="comment"
                                  rows="6"
                                  placeholder="What did you like or dislike about this product? Share your experience to help other customers."
                                  maxlength="1000"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition resize-none @error('comment') border-red-500 @enderror">{{ old('comment', $review->comment) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Maximum 1000 characters</p>
                        @error('comment')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-4 pt-4 border-t border-gray-100">
                        <button type="submit"
                                class="flex-1 px-6 py-3 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-600 transition">
                            Update Review
                        </button>
                        <a href="{{ route('customer.reviews.index') }}"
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
