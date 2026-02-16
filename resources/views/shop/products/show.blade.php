@extends('layouts.shop')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header with Back Link -->
    <div class="mb-8 relative">
        <!-- Back Link -->
        <a href="{{ route('shop.products') }}" class="absolute left-0 top-1 inline-flex items-center text-gray-500 hover:text-gray-700 text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back
        </a>

        <!-- Centered Title -->
        <div class="text-center">
            <h1 class="text-3xl font-heading font-bold text-gray-600">{{ $product->name }}</h1>
        </div>
    </div>

    <!-- Product Details -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Product Images Gallery -->
        <div>
            @if($product->images->count() > 0)
                <!-- Main Image -->
                <div class="mb-4 w-full h-[450px] bg-gray-50 rounded-lg overflow-hidden flex items-center justify-center">
                    <img id="main-product-image"
                         src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="max-w-full max-h-full object-contain cursor-pointer hover:opacity-90 transition"
                         onclick="openLightbox(this.src)">
                </div>

                <!-- Thumbnail Gallery -->
                @if($product->images->count() > 1)
                    <div class="flex gap-2">
                        @foreach($product->images as $image)
                            <button type="button"
                                    onclick="changeMainImage('{{ asset('storage/' . $image->image_path) }}')"
                                    class="thumbnail-btn w-16 h-16 flex-shrink-0 overflow-hidden border-2 transition hover:border-secondary-400 {{ $loop->first ? 'border-secondary-500' : 'border-transparent' }}">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <!-- No Image Placeholder -->
                <div class="w-full h-[450px] bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-32 h-32 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif
        </div>

        <!-- Product Info -->
        <div>
            <!-- Category & Brand Tags -->
            <div class="flex flex-wrap items-center gap-2 mb-4">
                @if($product->category)
                    <a href="{{ route('shop.products.category', $product->category) }}" class="inline-flex items-center px-3 py-1 bg-secondary-50 text-secondary-600 text-xs font-medium hover:bg-secondary-100 transition">
                        {{ $product->category->name }}
                    </a>
                @endif
                @if($product->brand)
                    <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-600 text-xs font-medium">
                        {{ $product->brand->name }}
                    </span>
                @endif
                @if($product->hasActiveDiscount())
                    <span class="inline-flex items-center px-3 py-1 bg-primary-50 text-primary-600 text-xs font-medium">
                        On Sale
                    </span>
                @endif
            </div>

            <!-- Price -->
            <div class="mb-4">
                <span class="text-3xl font-bold text-primary-500" id="display-price">{{ $product->price_range }}</span>
                <span class="text-sm text-gray-500 ml-2" id="original-price-display"></span>
            </div>

            <!-- Description -->
            @if($product->description)
                <div class="mb-6">
                    <p class="text-gray-500 text-sm leading-relaxed">
                        {!! nl2br(e($product->description)) !!}
                    </p>
                </div>
            @endif

            @php
                $variants = $product->activeVariants->where('stock_quantity', '>', 0);
                $hasStock = $variants->count() > 0;
            @endphp

            <!-- Variant Selection -->
            @if($hasStock)
                <div class="mb-6 pt-4 border-t border-gray-100">
                    <label class="block text-gray-600 font-medium mb-3 text-sm">Select Option:</label>
                    <div class="flex flex-wrap gap-2" id="variant-options">
                        @foreach($variants as $variant)
                            <label class="variant-option cursor-pointer">
                                <input type="radio"
                                       name="variant_id"
                                       value="{{ $variant->id }}"
                                       class="peer sr-only"
                                       data-price="{{ $variant->selling_price }}"
                                       data-original-price="{{ $variant->price }}"
                                       data-stock="{{ $variant->stock_quantity }}"
                                       data-has-discount="{{ $variant->hasActiveDiscount() ? 'true' : 'false' }}"
                                       data-discount-percentage="{{ $variant->discount_percentage ?? 0 }}"
                                       {{ $loop->first ? 'checked' : '' }}>
                                <div class="px-4 py-2 border transition-all
                                            peer-checked:border-secondary-500 peer-checked:bg-secondary-50 peer-checked:text-secondary-700
                                            hover:border-secondary-300 border-gray-200 text-gray-600">
                                    <span class="font-medium text-sm">{{ $variant->variant_name }}</span>
                                    <span class="text-xs ml-1">- Rs. {{ number_format($variant->selling_price, 0) }}</span>
                                    @if($variant->hasActiveDiscount())
                                        <span class="text-xs text-primary-500 ml-1">(-{{ number_format($variant->discount_percentage) }}%)</span>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="mb-6">
                    <span id="stock-status" class="font-medium flex items-center text-sm">
                        @php $firstVariant = $variants->first(); @endphp
                        @if($firstVariant->stock_quantity > 10)
                            <svg class="w-4 h-4 mr-1 text-secondary-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-secondary-600">In Stock</span>
                        @else
                            <svg class="w-4 h-4 mr-1 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-primary-500">Only {{ $firstVariant->stock_quantity }} left!</span>
                        @endif
                    </span>
                </div>

                <!-- Add to Cart Form -->
                @auth
                    <form action="{{ route('shop.cart.add') }}" method="POST" id="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" id="selected-variant-id" value="{{ $variants->first()->id }}">

                        <div class="flex items-center gap-4 mb-4">
                            <label class="text-gray-600 font-medium text-sm">Quantity:</label>
                            <div class="flex items-center border border-gray-200">
                                <button type="button" onclick="decrementQty()" class="px-4 py-2 text-gray-600 hover:text-gray-800 hover:bg-gray-50">-</button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $variants->first()->stock_quantity }}" class="w-16 text-center border-0 focus:ring-0 text-gray-700">
                                <button type="button" onclick="incrementQty()" class="px-4 py-2 text-gray-600 hover:text-gray-800 hover:bg-gray-50">+</button>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-primary-500 text-white py-3 hover:bg-primary-600 transition font-semibold flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Add to Cart
                        </button>
                    </form>
                @else
                    <div>
                        <a href="{{ route('login') }}" class="block w-full bg-primary-500 text-white py-3 hover:bg-primary-600 transition font-semibold text-center">
                            Login to Purchase
                        </a>
                        <p class="text-center text-gray-500 mt-2 text-sm">
                            Don't have an account? <a href="{{ route('register') }}" class="text-secondary-600 hover:text-secondary-700">Register</a>
                        </p>
                    </div>
                @endauth
            @else
                <!-- Out of Stock -->
                <div class="pt-4 border-t border-gray-100">
                    <span class="text-primary-500 font-medium flex items-center text-sm">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        Out of Stock
                    </span>
                </div>
            @endif
        </div>
    </div>

    <!-- Customer Reviews Section -->
    <div class="mt-12 pt-8 border-t border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-heading font-bold text-gray-600">Customer Reviews</h2>
                @if($product->review_count > 0)
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= round($product->average_rating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-gray-600 font-medium">{{ number_format($product->average_rating, 1) }}</span>
                        <span class="text-gray-400">|</span>
                        <span class="text-gray-500 text-sm">{{ $product->review_count }} {{ Str::plural('review', $product->review_count) }}</span>
                    </div>
                @endif
            </div>
        </div>

        @if($reviews->count() > 0)
            <div class="space-y-4">
                @foreach($reviews as $review)
                    <div class="bg-white rounded-lg border border-gray-200 p-5">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-3">
                                <!-- Avatar -->
                                <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0">
                                    <span class="text-primary-700 font-semibold text-sm">
                                        {{ strtoupper(substr($review->customer->name ?? 'U', 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $review->customer->name ?? 'Anonymous' }}</p>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <!-- Stars -->
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                            @endfor
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $review->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($review->title)
                            <h4 class="font-medium text-gray-800 mt-3">{{ $review->title }}</h4>
                        @endif

                        @if($review->comment)
                            <p class="text-gray-600 text-sm mt-2">{{ $review->comment }}</p>
                        @endif

                        <!-- Admin Response -->
                        @if($review->hasAdminResponse())
                            <div class="mt-4 p-3 bg-gray-50 rounded-lg border-l-4 border-primary-500">
                                <p class="text-xs text-gray-500 font-medium mb-1">Response from PetCare:</p>
                                <p class="text-sm text-gray-700">{{ $review->admin_response }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($reviews->hasPages())
                <div class="mt-6">
                    {{ $reviews->links() }}
                </div>
            @endif
        @else
            <div class="bg-gray-50 rounded-lg p-8 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
                <h3 class="text-gray-800 font-medium mb-1">No reviews yet</h3>
                <p class="text-gray-500 text-sm">Be the first to review this product after purchase!</p>
            </div>
        @endif
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-xl font-heading font-bold text-gray-600 mb-6">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                    @include('shop.partials.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    // Handle variant selection
    document.querySelectorAll('input[name="variant_id"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const price = parseFloat(this.dataset.price);
            const originalPrice = parseFloat(this.dataset.originalPrice);
            const stock = parseInt(this.dataset.stock);
            const hasDiscount = this.dataset.hasDiscount === 'true';
            const discountPercentage = parseFloat(this.dataset.discountPercentage);

            // Update hidden field
            document.getElementById('selected-variant-id').value = this.value;

            // Update price display
            const priceDisplay = document.getElementById('display-price');
            const originalPriceDisplay = document.getElementById('original-price-display');

            priceDisplay.textContent = 'Rs. ' + price.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            if (hasDiscount) {
                originalPriceDisplay.innerHTML = '<span class="line-through">Rs. ' + originalPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</span> <span class="text-red-600">-' + discountPercentage + '%</span>';
            } else {
                originalPriceDisplay.innerHTML = '';
            }

            // Update stock status
            const stockStatus = document.getElementById('stock-status');
            if (stock > 10) {
                stockStatus.innerHTML = '<svg class="w-4 h-4 mr-1 text-secondary-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg><span class="text-secondary-600">In Stock</span>';
            } else {
                stockStatus.innerHTML = '<svg class="w-4 h-4 mr-1 text-primary-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg><span class="text-primary-500">Only ' + stock + ' left!</span>';
            }

            // Update quantity max
            const qtyInput = document.getElementById('quantity');
            qtyInput.max = stock;
            if (parseInt(qtyInput.value) > stock) {
                qtyInput.value = stock;
            }
        });
    });

    function incrementQty() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.max);
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }

    // Image gallery functions
    function changeMainImage(src) {
        document.getElementById('main-product-image').src = src;

        // Update thumbnail borders
        document.querySelectorAll('.thumbnail-btn').forEach(btn => {
            const img = btn.querySelector('img');
            if (img.src === src) {
                btn.classList.remove('border-transparent');
                btn.classList.add('border-secondary-500');
            } else {
                btn.classList.remove('border-secondary-500');
                btn.classList.add('border-transparent');
            }
        });
    }

    // Lightbox functions
    function openLightbox(src) {
        const lightbox = document.createElement('div');
        lightbox.id = 'lightbox';
        lightbox.className = 'fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4 cursor-pointer';
        lightbox.onclick = closeLightbox;
        lightbox.innerHTML = `
            <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-gray-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img src="${src}" class="max-w-full max-h-full object-contain" onclick="event.stopPropagation()">
        `;
        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        if (lightbox) {
            lightbox.remove();
            document.body.style.overflow = '';
        }
    }

    // Close lightbox on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLightbox();
        }
    });
</script>
@endsection
