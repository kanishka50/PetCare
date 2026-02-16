@extends('layouts.customer')

@section('title', 'Order ' . $order->order_number)

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('customer.dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><a href="{{ route('customer.orders.index') }}" class="text-gray-500 hover:text-primary-600">My Orders</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-800 font-medium">{{ $order->order_number }}</span></li>
    </ol>
</nav>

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

<!-- Order Header Card -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
    <div class="p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <!-- Order Icon -->
                <div class="w-14 h-14 rounded-xl bg-primary-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $order->order_number }}</h1>
                    <p class="text-gray-500 text-sm mt-1">Placed on {{ $order->created_at->format('F d, Y') }} at {{ $order->created_at->format('h:i A') }}</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <!-- Order Status -->
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
                    @switch($order->status)
                        @case('pending') bg-amber-100 text-amber-700 @break
                        @case('confirmed') bg-blue-100 text-blue-700 @break
                        @case('processing') bg-indigo-100 text-indigo-700 @break
                        @case('shipped') bg-purple-100 text-purple-700 @break
                        @case('delivered') bg-green-100 text-green-700 @break
                        @case('cancelled') bg-red-100 text-red-700 @break
                        @default bg-gray-100 text-gray-700
                    @endswitch
                ">
                    @switch($order->status)
                        @case('pending')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @break
                        @case('confirmed')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @break
                        @case('processing')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            @break
                        @case('shipped')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                            @break
                        @case('delivered')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @break
                        @case('cancelled')
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            @break
                    @endswitch
                    {{ ucfirst($order->status) }}
                </span>
                <!-- Payment Status -->
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
                    @switch($order->payment_status)
                        @case('pending') bg-amber-100 text-amber-700 @break
                        @case('paid') bg-secondary-100 text-secondary-700 @break
                        @case('failed') bg-red-100 text-red-700 @break
                        @case('refunded') bg-gray-100 text-gray-700 @break
                        @default bg-gray-100 text-gray-700
                    @endswitch
                ">
                    @if($order->payment_status === 'paid')
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @else
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    @endif
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Order Progress -->
    @if($order->status !== 'cancelled')
        <div class="px-6 pb-6">
            <div class="bg-gray-50 rounded-xl p-4">
                <div class="relative">
                    @php
                        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                        $currentIndex = array_search($order->status, $statuses);
                        if ($currentIndex === false) $currentIndex = 0;
                    @endphp
                    <!-- Progress Line Background -->
                    <div class="absolute top-5 left-0 right-0 h-1 bg-gray-200 rounded-full" style="margin-left: 10%; margin-right: 10%;"></div>
                    <!-- Progress Line Active -->
                    <div class="absolute top-5 left-0 h-1 bg-secondary-500 rounded-full transition-all duration-500" style="margin-left: 10%; width: {{ $currentIndex > 0 ? (($currentIndex / (count($statuses) - 1)) * 80) : 0 }}%;"></div>

                    <div class="flex justify-between items-start relative">
                        @foreach($statuses as $index => $status)
                            <div class="flex flex-col items-center" style="width: 20%;">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 transition-all
                                    {{ $index <= $currentIndex ? 'bg-secondary-500 border-secondary-500 text-white' : 'bg-white border-gray-300 text-gray-400' }}">
                                    @if($index < $currentIndex)
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @elseif($index === $currentIndex)
                                        <div class="w-3 h-3 bg-white rounded-full"></div>
                                    @else
                                        <span class="text-sm font-medium">{{ $index + 1 }}</span>
                                    @endif
                                </div>
                                <span class="text-xs mt-2 text-center font-medium {{ $index <= $currentIndex ? 'text-secondary-600' : 'text-gray-400' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="px-6 pb-6">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-800">This order has been cancelled</p>
                        @if($order->cancellation_reason)
                            <p class="text-red-600 text-sm mt-1">Reason: {{ $order->cancellation_reason }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Order Items -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden mb-6">
    <div class="p-5 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            Order Items ({{ $order->items->count() }})
        </h2>
    </div>
    <div class="divide-y divide-gray-100">
        @foreach($order->items as $item)
            @php
                // Check if user has already reviewed this product for this order
                $hasReviewed = $item->product && \App\Models\ProductReview::where('customer_id', auth()->id())
                    ->where('product_id', $item->product_id)
                    ->where('order_id', $order->id)
                    ->exists();
            @endphp
            <div class="p-5 flex gap-4">
                @if($item->product && $item->product->images->first())
                    <img src="{{ Storage::url($item->product->images->first()->image_path) }}"
                         alt="{{ $item->product_name }}"
                         class="w-16 h-16 object-cover rounded-lg flex-shrink-0 border border-gray-200">
                @else
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <h3 class="font-medium text-gray-800">{{ $item->product_name }}</h3>
                    @if($item->variant_name)
                        <p class="text-sm text-secondary-600 font-medium">{{ $item->variant_name }}</p>
                    @endif
                    <p class="text-sm text-gray-500 mt-1">{{ $item->quantity }} × Rs. {{ number_format($item->unit_price, 2) }}</p>

                    <!-- Review Button (only for delivered orders) -->
                    @if($order->status === 'delivered' && $item->product)
                        @if($hasReviewed)
                            <span class="inline-flex items-center mt-2 text-xs text-secondary-600">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Reviewed
                            </span>
                        @else
                            <a href="{{ route('customer.reviews.create', ['order_id' => $order->id, 'product_id' => $item->product_id]) }}"
                               class="inline-flex items-center mt-2 px-3 py-1 text-xs font-medium text-amber-700 bg-amber-50 rounded-lg hover:bg-amber-100 transition">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                Write Review
                            </a>
                        @endif
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-semibold text-gray-800">Rs. {{ number_format($item->subtotal, 2) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                Order Summary
            </h2>
        </div>
        <div class="p-5">
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-medium text-gray-800">Rs. {{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Delivery Fee</span>
                    @if($order->delivery_fee == 0)
                        <span class="font-medium text-secondary-600">FREE</span>
                    @else
                        <span class="font-medium text-gray-800">Rs. {{ number_format($order->delivery_fee, 2) }}</span>
                    @endif
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Discount</span>
                        <span class="font-medium text-green-600">-Rs. {{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="border-t border-gray-100 pt-3 flex justify-between">
                    <span class="font-semibold text-gray-800">Total</span>
                    <span class="text-xl font-bold text-primary-600">Rs. {{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                        @if($order->payment_method === 'card')
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        @elseif($order->payment_method === 'bank_transfer')
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                        @else
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Payment Method</p>
                        <p class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    </div>
                </div>
                @if($order->paid_at)
                    <div class="mt-3 flex items-center gap-2 text-sm text-secondary-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Paid on {{ $order->paid_at->format('M d, Y \a\t h:i A') }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delivery Address -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Delivery Information
            </h2>
        </div>
        <div class="p-5 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Delivery Address</p>
                    <p class="text-gray-800">{{ $order->delivery_address }}</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone Number</p>
                    <p class="text-gray-800">{{ $order->delivery_phone }}</p>
                </div>
            </div>
            @if($order->delivery_notes)
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Delivery Notes</p>
                        <p class="text-gray-800">{{ $order->delivery_notes }}</p>
                    </div>
                </div>
            @endif
            @if($order->tracking_info)
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mt-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-purple-600 font-medium">Tracking Number</p>
                            <p class="font-mono text-purple-800 font-semibold">{{ $order->tracking_info }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Bank Transfer Instructions -->
@if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
    <div class="bg-blue-50 border border-blue-200 rounded-xl overflow-hidden mb-6">
        <div class="p-5 border-b border-blue-200 bg-blue-100/50">
            <h3 class="font-semibold text-blue-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
                Bank Transfer Details
            </h3>
        </div>
        <div class="p-5">
            <p class="text-blue-700 mb-4">Please transfer the total amount to the following account:</p>
            <div class="bg-white rounded-xl p-4 space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-gray-600 text-sm">Bank</span>
                    <span class="font-medium text-gray-800">Commercial Bank of Ceylon</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-gray-600 text-sm">Account Name</span>
                    <span class="font-medium text-gray-800">Pet Shop Ceylon</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-gray-600 text-sm">Account Number</span>
                    <span class="font-mono font-semibold text-gray-800">1234567890</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                    <span class="text-gray-600 text-sm">Branch</span>
                    <span class="font-medium text-gray-800">Colombo Main</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-gray-600 text-sm">Reference</span>
                    <span class="font-mono font-semibold text-primary-600">{{ $order->order_number }}</span>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2 text-sm text-blue-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Please include your order number as the payment reference.
            </div>
        </div>
    </div>
@endif

<!-- Actions (only show if there are actions available) -->
@if($order->status === 'shipped' || in_array($order->status, ['pending', 'confirmed']))
<div class="bg-white rounded-xl shadow-sm p-5">
    <div class="flex flex-wrap gap-3">
        @if($order->status === 'shipped')
            <a href="{{ route('customer.orders.track', $order) }}"
               class="inline-flex items-center px-5 py-2.5 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                </svg>
                Track Order
            </a>
            <form action="{{ route('customer.orders.confirm-delivery', $order) }}" method="POST" class="inline"
                  onsubmit="return confirm('Have you received your order? This will mark the order as delivered.')">
                @csrf
                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 bg-secondary-500 text-white rounded-lg hover:bg-secondary-600 transition font-medium text-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Confirm Delivery
                </button>
            </form>
        @endif
        @if(in_array($order->status, ['pending', 'confirmed']))
            <a href="{{ route('customer.orders.cancel', $order) }}"
               class="inline-flex items-center px-5 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition font-medium text-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Cancel Order
            </a>
        @endif
    </div>
</div>
@endif
@endsection
