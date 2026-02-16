@extends('layouts.shop')

@section('title', 'Products')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-heading font-bold text-gray-600">Our Products</h1>
        <p class="mt-2 text-gray-500">Discover quality products for your beloved pets.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white border border-gray-200 p-6 sticky top-24">
                <h3 class="font-semibold text-gray-700 mb-4">Filters</h3>

                <form action="{{ route('shop.products') }}" method="GET">
                    <!-- Search -->
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <!-- Categories -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-600 mb-3 text-sm">Categories</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-secondary-500 focus:ring-secondary-500">
                                <span class="ml-2 text-gray-600 text-sm">All Categories</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="category" value="{{ $category->id }}" {{ request('category') == $category->id ? 'checked' : '' }} class="text-secondary-500 focus:ring-secondary-500">
                                    <span class="ml-2 text-gray-600 text-sm">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-600 mb-3 text-sm">Price Range</h4>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full px-3 py-2 border border-gray-200 text-sm focus:ring-secondary-500 focus:border-secondary-500">
                            <span class="text-gray-400">-</span>
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full px-3 py-2 border border-gray-200 text-sm focus:ring-secondary-500 focus:border-secondary-500">
                        </div>
                    </div>

                    <!-- Prescription -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-600 mb-3 text-sm">Prescription</h4>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="prescription" value="" {{ !request('prescription') ? 'checked' : '' }} class="text-secondary-500 focus:ring-secondary-500">
                                <span class="ml-2 text-gray-600 text-sm">All Products</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="prescription" value="no" {{ request('prescription') === 'no' ? 'checked' : '' }} class="text-secondary-500 focus:ring-secondary-500">
                                <span class="ml-2 text-gray-600 text-sm">No Prescription</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="prescription" value="yes" {{ request('prescription') === 'yes' ? 'checked' : '' }} class="text-secondary-500 focus:ring-secondary-500">
                                <span class="ml-2 text-gray-600 text-sm">Prescription Required</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-secondary-500 text-white py-2.5 hover:bg-secondary-600 transition font-medium">
                        Apply Filters
                    </button>

                    @if(request()->hasAny(['category', 'min_price', 'max_price', 'prescription', 'search']))
                        <a href="{{ route('shop.products') }}" class="block text-center mt-3 text-gray-500 hover:text-secondary-600 text-sm">
                            Clear Filters
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Sort -->
            <div class="flex justify-end mb-6">
                <div class="flex items-center gap-2">
                    <label class="text-gray-500 text-sm">Sort by:</label>
                    <select onchange="window.location.href=this.value" class="border border-gray-200 px-3 py-2 text-sm focus:ring-secondary-500 focus:border-secondary-500 text-gray-600">
                        <option value="{{ route('shop.products', array_merge(request()->except('sort'), ['sort' => 'latest'])) }}" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>
                            Latest
                        </option>
                        <option value="{{ route('shop.products', array_merge(request()->except('sort'), ['sort' => 'price_low'])) }}" {{ request('sort') === 'price_low' ? 'selected' : '' }}>
                            Price: Low to High
                        </option>
                        <option value="{{ route('shop.products', array_merge(request()->except('sort'), ['sort' => 'price_high'])) }}" {{ request('sort') === 'price_high' ? 'selected' : '' }}>
                            Price: High to Low
                        </option>
                        <option value="{{ route('shop.products', array_merge(request()->except('sort'), ['sort' => 'name'])) }}" {{ request('sort') === 'name' ? 'selected' : '' }}>
                            Name: A-Z
                        </option>
                    </select>
                </div>
            </div>

            <!-- Search Results Info -->
            @if(request('search'))
                <div class="bg-secondary-50 p-4 mb-6">
                    <p class="text-gray-600">Search results for: <span class="font-semibold text-secondary-700">"{{ request('search') }}"</span></p>
                </div>
            @endif

            <!-- Products -->
            @if($products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                    <div class="mt-10 flex items-center justify-center gap-2">
                        {{-- Previous Button --}}
                        @if($products->onFirstPage())
                            <span class="px-4 py-2 text-gray-400 cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 text-gray-600 hover:text-secondary-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if($page == $products->currentPage())
                                <span class="w-10 h-10 flex items-center justify-center bg-secondary-500 text-white font-medium">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-secondary-50 transition font-medium">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Next Button --}}
                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 text-gray-600 hover:text-secondary-600 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        @else
                            <span class="px-4 py-2 text-gray-400 cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        @endif
                    </div>
                @endif
            @else
                <div class="bg-white border border-gray-200 p-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">No products found</h3>
                    <p class="text-gray-500 mb-4">Try adjusting your filters or search terms.</p>
                    <a href="{{ route('shop.products') }}" class="text-secondary-600 hover:text-secondary-700 font-medium">
                        View all products
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
