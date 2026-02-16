@extends('layouts.customer')

@section('title', 'My Orders')

@section('content')
<!-- Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">My Orders</h1>
    <p class="text-gray-600 mt-1">Track and manage your orders</p>
</div>

<!-- Search and Filters Card -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-6">
    <!-- Search Bar -->
    <form method="GET" action="{{ route('customer.orders.index') }}" class="mb-4">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by order number or product name..."
                   class="w-full pl-10 pr-24 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <div class="absolute right-2 top-1.5 flex gap-1">
                @if(request('search'))
                    <a href="{{ route('customer.orders.index', request('status') ? ['status' => request('status')] : []) }}"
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
        <a href="{{ route('customer.orders.index') }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-primary-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            All Orders
            <span class="ml-1 {{ !request('status') ? 'text-primary-100' : 'text-gray-400' }}">({{ $counts['all'] }})</span>
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'pending']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'pending' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Pending
            <span class="ml-1 {{ request('status') === 'pending' ? 'text-amber-100' : 'text-gray-400' }}">({{ $counts['pending'] }})</span>
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'confirmed']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'confirmed' || request('status') === 'processing' ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Processing
            <span class="ml-1 {{ request('status') === 'confirmed' || request('status') === 'processing' ? 'text-blue-100' : 'text-gray-400' }}">({{ $counts['processing'] }})</span>
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'shipped']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'shipped' ? 'bg-purple-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Shipped
            <span class="ml-1 {{ request('status') === 'shipped' ? 'text-purple-100' : 'text-gray-400' }}">({{ $counts['shipped'] }})</span>
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'delivered']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'delivered' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Delivered
            <span class="ml-1 {{ request('status') === 'delivered' ? 'text-green-100' : 'text-gray-400' }}">({{ $counts['delivered'] }})</span>
        </a>
        <a href="{{ route('customer.orders.index', ['status' => 'cancelled']) }}"
           class="px-3 py-1.5 rounded-full text-sm font-medium transition {{ request('status') === 'cancelled' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            Cancelled
            <span class="ml-1 {{ request('status') === 'cancelled' ? 'text-red-100' : 'text-gray-400' }}">({{ $counts['cancelled'] }})</span>
        </a>
    </div>
</div>

<!-- Orders List -->
@if($orders->isEmpty())
    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No Orders Found</h3>
        <p class="text-gray-500 mb-6">
            @if(request('status') || request('search'))
                No orders match your current filters.
            @else
                You haven't placed any orders yet.
            @endif
        </p>
        <a href="{{ route('shop.products') }}" class="inline-flex items-center bg-primary-500 text-white px-6 py-2.5 rounded-lg hover:bg-primary-600 transition font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            Start Shopping
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-5">
                    <!-- Order Header Row -->
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                        <div class="flex items-center gap-4">
                            <!-- Order Icon based on status -->
                            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0
                                @switch($order->status)
                                    @case('pending')
                                        bg-amber-100 text-amber-600
                                        @break
                                    @case('confirmed')
                                    @case('processing')
                                        bg-blue-100 text-blue-600
                                        @break
                                    @case('shipped')
                                        bg-purple-100 text-purple-600
                                        @break
                                    @case('delivered')
                                        bg-green-100 text-green-600
                                        @break
                                    @case('cancelled')
                                        bg-red-100 text-red-600
                                        @break
                                    @default
                                        bg-gray-100 text-gray-600
                                @endswitch
                            ">
                                @switch($order->status)
                                    @case('pending')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        @break
                                    @case('confirmed')
                                    @case('processing')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        @break
                                    @case('shipped')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                        </svg>
                                        @break
                                    @case('delivered')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        @break
                                    @case('cancelled')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        @break
                                    @default
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                @endswitch
                            </div>

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-semibold text-gray-800">{{ $order->order_number }}</h3>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        @switch($order->status)
                                            @case('pending')
                                                bg-amber-100 text-amber-700
                                                @break
                                            @case('confirmed')
                                            @case('processing')
                                                bg-blue-100 text-blue-700
                                                @break
                                            @case('shipped')
                                                bg-purple-100 text-purple-700
                                                @break
                                            @case('delivered')
                                                bg-green-100 text-green-700
                                                @break
                                            @case('cancelled')
                                                bg-red-100 text-red-700
                                                @break
                                            @default
                                                bg-gray-100 text-gray-700
                                        @endswitch
                                    ">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @if($order->payment_status === 'paid')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            Paid
                                        </span>
                                    @elseif($order->payment_status === 'pending' && $order->status !== 'cancelled')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                            Payment Pending
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    {{ $order->created_at->format('M d, Y') }} at {{ $order->created_at->format('h:i A') }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-800">Rs. {{ number_format($order->total_amount, 2) }}</p>
                            <p class="text-sm text-gray-500">{{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</p>
                        </div>
                    </div>

                    <!-- Order Items Summary -->
                    <div class="bg-gray-50 rounded-lg p-3 mb-4">
                        <div class="flex flex-wrap gap-2 text-sm text-gray-600">
                            @foreach($order->items->take(3) as $item)
                                <span class="inline-flex items-center bg-white px-2.5 py-1 rounded-md border border-gray-200">
                                    {{ Str::limit($item->product_name, 20) }}
                                    @if($item->variant_name)
                                        <span class="text-gray-400 mx-1">-</span>
                                        <span class="text-gray-500">{{ $item->variant_name }}</span>
                                    @endif
                                    <span class="text-gray-400 ml-1">x{{ $item->quantity }}</span>
                                </span>
                            @endforeach
                            @if($order->items->count() > 3)
                                <span class="inline-flex items-center px-2.5 py-1 text-gray-500">
                                    +{{ $order->items->count() - 3 }} more
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Order Footer -->
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-4 text-sm text-gray-500">
                            <!-- Payment Method -->
                            <span class="flex items-center gap-1">
                                @if($order->payment_method === 'card')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    Card
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Cash on Delivery
                                @endif
                            </span>

                            @if($order->status === 'shipped' && $order->tracking_info)
                                <span class="flex items-center gap-1 text-purple-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    {{ $order->tracking_info }}
                                </span>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            @if($order->status === 'shipped')
                                <a href="{{ route('customer.orders.track', $order) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-purple-600 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-sm font-medium">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                    </svg>
                                    Track
                                </a>
                            @endif

                            @if(in_array($order->status, ['pending', 'confirmed']))
                                <a href="{{ route('customer.orders.cancel', $order) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                                    Cancel
                                </a>
                            @endif

                            <a href="{{ route('customer.orders.show', $order) }}"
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
    @if($orders->hasPages())
        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endif
@endsection
