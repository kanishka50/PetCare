@extends('layouts.customer')

@section('title', 'My Reviews')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">My Reviews</span></li>
    </ol>
</nav>

<!-- Page Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">My Reviews</h1>
        <p class="text-gray-500 text-sm mt-1">View and manage your product reviews</p>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-red-700 font-medium">{{ session('error') }}</p>
        </div>
    </div>
@endif

@if($reviews->count() > 0)
    <div class="space-y-4">
        @foreach($reviews as $review)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-5">
                    <div class="flex gap-4">
                        <!-- Product Image -->
                        @if($review->product && $review->product->image)
                            <img src="{{ asset('storage/' . $review->product->image) }}"
                                 alt="{{ $review->product->name }}"
                                 class="w-20 h-20 object-cover rounded-lg flex-shrink-0 border border-gray-200">
                        @else
                            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif

                        <div class="flex-1 min-w-0">
                            <!-- Product Name -->
                            <h3 class="font-semibold text-gray-800">
                                @if($review->product)
                                    <a href="{{ route('shop.products.show', $review->product) }}" class="hover:text-primary-600">
                                        {{ $review->product->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Product no longer available</span>
                                @endif
                            </h3>

                            <!-- Rating Stars -->
                            <div class="flex items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endfor
                                <span class="text-sm text-gray-500 ml-1">{{ $review->rating }}/5</span>
                            </div>

                            <!-- Review Title -->
                            @if($review->title)
                                <p class="font-medium text-gray-700 mt-2">{{ $review->title }}</p>
                            @endif

                            <!-- Review Comment -->
                            @if($review->comment)
                                <p class="text-gray-600 text-sm mt-1">{{ $review->comment }}</p>
                            @endif

                            <!-- Review Meta -->
                            <div class="flex items-center gap-4 mt-3 text-xs text-gray-500">
                                <span>Reviewed on {{ $review->created_at->format('M d, Y') }}</span>
                                @if($review->order)
                                    <span>Order: {{ $review->order->order_number }}</span>
                                @endif
                            </div>

                            <!-- Admin Response -->
                            @if($review->hasAdminResponse())
                                <div class="mt-3 p-3 bg-gray-50 rounded-lg border-l-4 border-primary-500">
                                    <p class="text-xs text-gray-500 font-medium mb-1">Response from PetCare:</p>
                                    <p class="text-sm text-gray-700">{{ $review->admin_response }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2 flex-shrink-0">
                            @if($review->canBeEdited())
                                <a href="{{ route('customer.reviews.edit', $review) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('customer.reviews.destroy', $review) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition w-full">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400 text-center">Edit period expired</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No reviews yet</h3>
        <p class="text-gray-500 mb-6">You haven't written any reviews yet. After receiving a delivered order, you can review the products you purchased.</p>
        <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center px-5 py-2.5 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            View My Orders
        </a>
    </div>
@endif
@endsection
