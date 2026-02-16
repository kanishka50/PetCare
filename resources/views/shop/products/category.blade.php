@extends('layouts.shop')

@section('title', $category->name)

@section('content')
<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-emerald-600">Home</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><a href="{{ route('shop.products') }}" class="text-gray-500 hover:text-emerald-600">Products</a></li>
                <li><span class="text-gray-400">/</span></li>
                <li><span class="text-gray-800 font-medium">{{ $category->name }}</span></li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h3 class="font-semibold text-gray-800 mb-4">Categories</h3>
                    <div class="space-y-2">
                        <a href="{{ route('shop.products') }}" class="block py-2 px-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-emerald-600 transition">
                            All Products
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('shop.products.category', $cat) }}"
                                class="block py-2 px-3 rounded-lg transition {{ $cat->id === $category->id ? 'bg-emerald-50 text-emerald-600 font-medium' : 'text-gray-600 hover:bg-gray-50 hover:text-emerald-600' }}">
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="flex-1">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h1>
                        <p class="text-gray-600">{{ $products->total() }} products</p>
                        @if($category->description)
                            <p class="text-gray-500 mt-2">{{ $category->description }}</p>
                        @endif
                    </div>

                    <!-- Sort -->
                    <div class="flex items-center gap-2">
                        <label class="text-gray-600 text-sm">Sort by:</label>
                        <select onchange="window.location.href=this.value" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="{{ route('shop.products.category', array_merge([$category], request()->except('sort'), ['sort' => 'latest'])) }}" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>
                                Latest
                            </option>
                            <option value="{{ route('shop.products.category', array_merge([$category], request()->except('sort'), ['sort' => 'price_low'])) }}" {{ request('sort') === 'price_low' ? 'selected' : '' }}>
                                Price: Low to High
                            </option>
                            <option value="{{ route('shop.products.category', array_merge([$category], request()->except('sort'), ['sort' => 'price_high'])) }}" {{ request('sort') === 'price_high' ? 'selected' : '' }}>
                                Price: High to Low
                            </option>
                            <option value="{{ route('shop.products.category', array_merge([$category], request()->except('sort'), ['sort' => 'name'])) }}" {{ request('sort') === 'name' ? 'selected' : '' }}>
                                Name: A-Z
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Products -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            @include('shop.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-sm p-12 text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">No products in this category</h3>
                        <p class="text-gray-600 mb-4">Check back soon for new products!</p>
                        <a href="{{ route('shop.products') }}" class="text-emerald-600 hover:text-emerald-700 font-medium">
                            Browse all products
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
