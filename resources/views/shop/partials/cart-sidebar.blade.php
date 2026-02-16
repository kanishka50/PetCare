<!-- Cart Sidebar -->
<div x-show="cartOpen"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50"
     @click="cartOpen = false"
     style="display: none;">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-dark/50"></div>
</div>

<!-- Sidebar Panel -->
<div x-show="cartOpen"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="translate-x-full"
     class="fixed top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl z-50 flex flex-col"
     @click.away="cartOpen = false"
     style="display: none;">

    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b">
        <h2 class="text-lg font-heading font-semibold text-dark">Shopping Cart</h2>
        <button @click="cartOpen = false" class="p-2 text-gray-400 hover:text-gray-600 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Cart Items -->
    <div class="flex-1 overflow-y-auto px-6 py-4" id="cart-sidebar-items">
        @auth
            @php
                $cartItems = \App\Models\CartItem::where('customer_id', auth()->id())
                    ->with(['product', 'variant'])
                    ->get();
                $subtotal = $cartItems->sum(function($item) {
                    return $item->quantity * ($item->variant ? $item->variant->selling_price : $item->product->min_price);
                });
            @endphp

            @if($cartItems->count() > 0)
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex gap-4 pb-4 border-b border-gray-100">
                            <!-- Product Image -->
                            <div class="flex-shrink-0">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover">
                                @else
                                    <div class="w-16 h-16 bg-gray-100 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-medium text-dark truncate">{{ $item->product->name }}</h3>
                                @if($item->variant)
                                    <p class="text-xs text-gray-500">{{ $item->variant->variant_name }}</p>
                                @endif
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-sm text-gray-600">Qty: {{ $item->quantity }}</span>
                                    <span class="text-sm font-semibold text-primary-500">
                                        Rs. {{ number_format($item->quantity * ($item->variant ? $item->variant->selling_price : $item->product->min_price), 2) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Remove Button -->
                            <form action="{{ route('shop.cart.remove', $item) }}" method="POST" class="flex-shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 text-gray-400 hover:text-red-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p class="text-gray-500 font-medium mb-2">Your cart is empty</p>
                    <p class="text-gray-400 text-sm mb-4">Add some products to get started</p>
                    <a href="{{ route('shop.products') }}" @click="cartOpen = false" class="text-primary-500 hover:text-primary-600 font-medium text-sm">
                        Browse Products
                    </a>
                </div>
            @endif
        @else
            <div class="flex flex-col items-center justify-center h-full text-center">
                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <p class="text-gray-500 font-medium mb-2">Please login to view cart</p>
                <a href="{{ route('login') }}" class="text-primary-500 hover:text-primary-600 font-medium text-sm">
                    Login
                </a>
            </div>
        @endauth
    </div>

    <!-- Footer -->
    @auth
        @if($cartItems->count() > 0)
            <div class="border-t px-6 py-4 bg-gray-50">
                <!-- Subtotal -->
                <div class="flex items-center justify-between mb-2">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="text-lg font-semibold text-dark">Rs. {{ number_format($subtotal, 2) }}</span>
                </div>

                @if($subtotal < 5000)
                    <p class="text-xs text-gray-500 mb-4">
                        Add Rs. {{ number_format(5000 - $subtotal, 2) }} more for free shipping
                    </p>
                @else
                    <p class="text-xs text-green-600 mb-4">You qualify for free shipping!</p>
                @endif

                <!-- Buttons -->
                <div class="space-y-2">
                    <a href="{{ route('shop.checkout') }}" class="block w-full bg-primary-500 text-white py-3 text-center font-semibold hover:bg-primary-600 transition">
                        Checkout
                    </a>
                    <a href="{{ route('shop.cart') }}" @click="cartOpen = false" class="block w-full bg-gray-200 text-dark py-3 text-center font-medium hover:bg-gray-300 transition">
                        View Cart
                    </a>
                </div>
            </div>
        @endif
    @endauth
</div>
