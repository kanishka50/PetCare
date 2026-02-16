@extends('layouts.shop')

@section('title', 'Shopping Cart')

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-emerald-600">Home</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><span class="text-gray-800 font-medium">Shopping Cart</span></li>
            </ol>
        </nav>

        <h1 class="text-2xl font-bold text-gray-800 mb-8">Shopping Cart</h1>

        @if($cartItems->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="divide-y divide-gray-200">
                            @foreach($cartItems as $item)
                                <div class="p-6 flex items-start gap-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-lg">
                                        @else
                                            <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex-1">
                                        <div class="flex justify-between">
                                            <div>
                                                <h3 class="font-semibold text-gray-800">
                                                    <a href="{{ route('shop.products.show', $item->product) }}" class="hover:text-emerald-600">
                                                        {{ $item->product->name }}
                                                    </a>
                                                </h3>
                                                <p class="text-sm text-gray-500">{{ $item->product->category->name ?? 'Uncategorized' }}</p>
                                                @if($item->variant)
                                                    <p class="text-sm text-emerald-600 font-medium">{{ $item->variant->variant_name }}</p>
                                                @endif
                                                @if($item->hasDiscount())
                                                    <span class="inline-block mt-1 bg-green-100 text-green-700 text-xs px-2 py-1 rounded">
                                                        -{{ number_format($item->variant->discount_percentage) }}% Off
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <p class="font-semibold text-gray-800">Rs. {{ number_format($item->subtotal, 2) }}</p>
                                                @if($item->hasDiscount())
                                                    <p class="text-xs text-gray-400 line-through">Rs. {{ number_format($item->original_price * $item->quantity, 2) }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mt-4 flex items-center justify-between">
                                            <!-- Quantity -->
                                            <form action="{{ route('shop.cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <div class="flex items-center border border-gray-300 rounded-lg">
                                                    <button type="button" onclick="this.nextElementSibling.stepDown(); this.form.submit();" class="px-3 py-1 text-gray-600 hover:text-gray-800">-</button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->available_stock }}" class="w-12 text-center border-0 focus:ring-0 text-sm" onchange="this.form.submit()">
                                                    <button type="button" onclick="this.previousElementSibling.stepUp(); this.form.submit();" class="px-3 py-1 text-gray-600 hover:text-gray-800">+</button>
                                                </div>
                                                <span class="text-sm text-gray-500">x Rs. {{ number_format($item->unit_price, 2) }}</span>
                                            </form>

                                            <!-- Remove -->
                                            <form action="{{ route('shop.cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Stock Warning -->
                                        @if(!$item->isAvailable())
                                            <p class="mt-2 text-xs text-red-600">
                                                <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Only {{ $item->available_stock }} available
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Clear Cart -->
                        <div class="px-6 py-4 bg-gray-50 border-t flex justify-between items-center">
                            <a href="{{ route('shop.products') }}" class="text-emerald-600 hover:text-emerald-700 font-medium flex items-center">
                                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Continue Shopping
                            </a>
                            <form action="{{ route('shop.cart.clear') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-500 hover:text-red-600 text-sm font-medium">
                                    Clear Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h2>

                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                                <span>Rs. {{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                @if($subtotal >= 5000)
                                    <span class="text-green-600">FREE</span>
                                @else
                                    <span>Rs. 350.00</span>
                                @endif
                            </div>
                            @if($subtotal < 5000)
                                <p class="text-sm text-gray-500">
                                    Add Rs. {{ number_format(5000 - $subtotal, 2) }} more for free shipping!
                                </p>
                            @endif
                        </div>

                        <div class="border-t pt-4 mb-6">
                            <div class="flex justify-between text-lg font-semibold text-gray-800">
                                <span>Total</span>
                                <span>Rs. {{ number_format($subtotal >= 5000 ? $subtotal : $subtotal + 350, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('shop.checkout') }}" class="block w-full bg-emerald-600 text-white py-3 rounded-lg hover:bg-emerald-700 transition font-semibold text-center">
                            Proceed to Checkout
                        </a>

                        <div class="mt-6 text-center">
                            <div class="flex items-center justify-center gap-2 text-gray-500 text-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Secure Checkout
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Your cart is empty</h2>
                <p class="text-gray-600 mb-6">Looks like you haven't added any products yet.</p>
                <a href="{{ route('shop.products') }}" class="inline-block bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700 transition font-semibold">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
