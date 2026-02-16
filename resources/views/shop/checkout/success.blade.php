@extends('layouts.shop')

@section('title', 'Order Confirmed')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Success Header -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-heading font-bold text-gray-600 mb-2">Order Confirmed</h1>
        <p class="text-gray-400 text-sm">Thank you for your order. We'll send you a confirmation email shortly.</p>
    </div>

    <!-- Order Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <!-- Order Number Header -->
        <div class="bg-gray-900 px-6 py-5 text-center">
            <p class="text-gray-400 text-xs uppercase tracking-wider mb-1">Order No.</p>
            <p class="text-xl font-semibold text-white tracking-wide">{{ $order->order_number }}</p>
        </div>

        <!-- Status Badge -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Order Status</p>
                    <span class="inline-flex items-center px-3 py-1 mt-1 rounded-full text-sm font-medium
                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                        @elseif($order->status === 'processing') bg-purple-100 text-purple-800
                        @elseif($order->status === 'shipped') bg-indigo-100 text-indigo-800
                        @elseif($order->status === 'delivered') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Payment</p>
                    <span class="inline-flex items-center px-3 py-1 mt-1 rounded-full text-sm font-medium
                        @if($order->payment_status === 'paid') bg-green-100 text-green-800
                        @elseif($order->payment_status === 'pending') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Order Details -->
        <div class="px-6 py-5 space-y-4">
            <!-- Date -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Order Date</span>
                <span class="font-medium text-gray-900">{{ $order->created_at->format('l, M j, Y') }}</span>
            </div>

            <!-- Time -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Order Time</span>
                <span class="font-medium text-gray-900">{{ $order->created_at->format('h:i A') }}</span>
            </div>

            <!-- Payment Method -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Payment Method</span>
                <span class="font-medium text-gray-900">
                    @switch($order->payment_method)
                        @case('cod')
                            Cash on Delivery
                            @break
                        @case('bank_transfer')
                            Bank Transfer
                            @break
                        @case('card')
                            Credit/Debit Card
                            @break
                        @default
                            {{ ucfirst($order->payment_method ?? 'N/A') }}
                    @endswitch
                </span>
            </div>

            <!-- Items Count -->
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Items</span>
                <span class="font-medium text-gray-900">{{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</span>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200"></div>

        <!-- Order Items -->
        <div class="px-6 py-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3">Order Items</p>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900 text-sm">{{ $item->product_name }}</p>
                            @if($item->variant_name)
                                <p class="text-xs text-primary-600">{{ $item->variant_name }}</p>
                            @endif
                            <p class="text-xs text-gray-500">Qty: {{ $item->quantity }} x Rs. {{ number_format($item->unit_price, 2) }}</p>
                        </div>
                        <p class="font-medium text-gray-900 text-sm">Rs. {{ number_format($item->subtotal, 2) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200"></div>

        <!-- Fee Summary -->
        <div class="px-6 py-5 space-y-3">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span class="text-gray-700">Rs. {{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Shipping</span>
                @if($order->delivery_fee == 0)
                    <span class="text-green-600 font-medium">FREE</span>
                @else
                    <span class="text-gray-700">Rs. {{ number_format($order->delivery_fee, 2) }}</span>
                @endif
            </div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500">Discount</span>
                    <span class="text-green-600 font-medium">-Rs. {{ number_format($order->discount_amount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                <span class="font-semibold text-gray-900">Total Amount</span>
                <span class="font-bold text-lg text-gray-900">Rs. {{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200"></div>

        <!-- Delivery Address -->
        <div class="px-6 py-5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Delivery Address</p>
            <p class="text-gray-900 text-sm">{{ $order->delivery_address }}</p>
            <p class="text-gray-600 text-sm mt-1">Phone: {{ $order->delivery_phone }}</p>
        </div>
    </div>

    <!-- Bank Transfer Instructions -->
    @if($order->payment_method === 'bank_transfer')
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-6">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold text-blue-800 text-sm mb-2">Bank Transfer Details</p>
                    <div class="text-blue-700 text-sm space-y-1">
                        <p><span class="text-blue-600">Bank:</span> Bank of Ceylon</p>
                        <p><span class="text-blue-600">Account Name:</span> Pet Care Shop (Pvt) Ltd</p>
                        <p><span class="text-blue-600">Account Number:</span> 1234567890</p>
                        <p><span class="text-blue-600">Branch:</span> Colombo Main</p>
                        <p class="pt-1"><span class="text-blue-600">Reference:</span> <span class="font-semibold">{{ $order->order_number }}</span></p>
                    </div>
                    <p class="text-blue-600 text-xs mt-3">
                        Please include the order number as the reference. Your order will be processed once payment is confirmed.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- COD Notice -->
    @if($order->payment_method === 'cod')
        <div class="bg-amber-50 border border-amber-200 rounded-lg p-5 mb-6">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-amber-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold text-amber-800 text-sm mb-1">Cash on Delivery</p>
                    <p class="text-amber-700 text-sm">Please keep <span class="font-semibold">Rs. {{ number_format($order->total_amount, 2) }}</span> ready when you receive your order.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Card Payment Success -->
    @if($order->payment_method === 'card' && $order->payment_status === 'paid')
        <div class="bg-green-50 border border-green-200 rounded-lg p-5 mb-6">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <p class="font-semibold text-green-800 text-sm mb-1">Payment Successful</p>
                    <p class="text-green-700 text-sm">Your card payment has been processed successfully.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="space-y-3">
        <a href="{{ route('customer.orders.show', $order) }}"
           class="block w-full text-center px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition font-medium">
            View Order Details
        </a>
        <a href="{{ route('customer.orders.index') }}"
           class="block w-full text-center px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
            My Orders
        </a>
    </div>
</div>
@endsection
