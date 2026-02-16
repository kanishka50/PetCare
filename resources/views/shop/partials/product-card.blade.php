<div class="group">
    <a href="{{ route('shop.products.show', $product) }}" class="block">
        <div class="relative overflow-hidden bg-white shadow-sm hover:shadow-lg transition-all duration-300 rounded-lg">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-52 object-cover">
            @else
                <div class="w-full h-52 bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center">
                    <svg class="w-14 h-14 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
            @endif

            <!-- Out of stock overlay -->
            @if(!$product->isInStock())
                <div class="absolute inset-0 bg-dark/60 backdrop-blur-sm flex items-center justify-center">
                    <span class="bg-white text-dark px-4 py-2 rounded-full font-semibold text-sm">Out of Stock</span>
                </div>
            @endif

            <!-- Add to cart button on hover -->
            @if($product->isInStock())
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-primary-500 text-white px-6 py-2.5 font-medium text-sm shadow-lg hover:bg-primary-600 transition rounded-lg">
                        Add to cart
                    </span>
                </div>
            @endif
        </div>
    </a>

    <!-- Product Info -->
    <div class="pt-3 text-center">
        <a href="{{ route('shop.products.show', $product) }}" class="block">
            <h3 class="text-sm font-medium text-gray-700 group-hover:text-primary-500 transition-colors line-clamp-1">
                {{ $product->name }}
            </h3>
        </a>
        <p class="text-base font-bold text-primary-500 mt-1">
            {{ $product->price_range }}
        </p>
    </div>
</div>
