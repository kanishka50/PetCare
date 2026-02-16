@extends('layouts.customer')

@section('title', 'Write a Review')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.orders.index') }}" class="text-gray-500 hover:text-primary-600">My Orders</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><a href="{{ route('customer.orders.show', $order) }}" class="text-gray-500 hover:text-primary-600">{{ $order->order_number }}</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">Write Review</span></li>
    </ol>
</nav>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-xl font-bold text-gray-800">Write a Review</h1>
    <p class="text-gray-500 text-sm mt-1">Share your experience with this product</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Review Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-5">
                <form action="{{ route('customer.reviews.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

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

                    <!-- Review Title -->
                    <div class="mb-5">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Review Title</label>
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title') }}"
                               placeholder="Summarize your experience"
                               maxlength="100"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Review Comment -->
                    <div class="mb-5">
                        <label for="comment" class="block text-sm font-medium text-gray-700 mb-1">Your Review</label>
                        <textarea name="comment"
                                  id="comment"
                                  rows="4"
                                  placeholder="What did you like or dislike about this product?"
                                  maxlength="1000"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition resize-none text-sm @error('comment') border-red-500 @enderror">{{ old('comment') }}</textarea>
                        @error('comment')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-5 py-2.5 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-600 transition text-sm">
                            Submit Review
                        </button>
                        <a href="{{ route('customer.orders.show', $order) }}"
                           class="px-5 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition text-center text-sm">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Product Info Sidebar -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm p-4">
            <h3 class="text-sm font-medium text-gray-500 mb-3">Reviewing Product</h3>
            <div class="flex gap-3">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-16 h-16 object-cover rounded-lg flex-shrink-0 border border-gray-200">
                @else
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <h4 class="font-semibold text-gray-800 text-sm">{{ $product->name }}</h4>
                    @if($orderItem->variant_name)
                        <p class="text-xs text-secondary-600 font-medium">{{ $orderItem->variant_name }}</p>
                    @endif
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <div class="text-xs text-gray-500 space-y-1">
                    <p><span class="font-medium">Order:</span> {{ $order->order_number }}</p>
                    <p><span class="font-medium">Purchased:</span> {{ $order->created_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
