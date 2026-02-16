@extends('layouts.shop')

@section('title', 'Home')

@section('content')
<!-- Hero Section - Image Slider -->
<section class="relative min-h-[600px] lg:min-h-[700px] flex items-center" x-data="{
    currentSlide: 0,
    slides: [
        '{{ asset('images/hero/hero-1.jpg') }}',
        '{{ asset('images/hero/hero-2.jpg') }}',
        '{{ asset('images/hero/hero-3.jpg') }}',
        '{{ asset('images/hero/hero-4.jpg') }}'
    ],
    autoSlide: null,
    init() {
        this.autoSlide = setInterval(() => {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        }, 5000);
    },
    goToSlide(index) {
        this.currentSlide = index;
        clearInterval(this.autoSlide);
        this.autoSlide = setInterval(() => {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        }, 5000);
    }
}">
    <!-- Background Images -->
    <div class="absolute inset-0">
        <template x-for="(slide, index) in slides" :key="index">
            <img
                :src="slide"
                alt="Happy pets"
                class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000"
                :class="currentSlide === index ? 'opacity-100' : 'opacity-0'"
            >
        </template>
        <!-- Dark Overlay for better text readability -->
        <div class="absolute inset-0 bg-gradient-to-r from-dark/70 via-dark/50 to-transparent"></div>
    </div>

    <!-- Content -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-2xl">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading font-bold text-white mb-6 leading-tight">
                All pets just <span class="text-primary-400">adore</span> their time here.
            </h1>
            <p class="text-lg text-white/90 mb-8 max-w-xl">
                Premium pet food, toys, accessories, and expert veterinary care. Give your furry friends the love they deserve.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('shop.products') }}" class="bg-primary-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-primary-600 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Shop Now
                </a>
                <a href="{{ route('booking.services') }}" class="bg-white/10 backdrop-blur-sm border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-dark transition">
                    Book Appointment
                </a>
            </div>
        </div>
    </div>

    <!-- Slider Navigation Dots -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3">
        <template x-for="(slide, index) in slides" :key="'dot-' + index">
            <button
                @click="goToSlide(index)"
                class="w-3 h-3 rounded-full transition-all duration-300 focus:outline-none"
                :class="currentSlide === index ? 'bg-primary-500 w-8' : 'bg-white/50 hover:bg-white/80'"
                :aria-label="'Go to slide ' + (index + 1)"
            ></button>
        </template>
    </div>

    <!-- Slider Arrows -->
    <button
        @click="goToSlide((currentSlide - 1 + slides.length) % slides.length)"
        class="absolute left-4 lg:left-8 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/20 transition focus:outline-none"
        aria-label="Previous slide"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button
        @click="goToSlide((currentSlide + 1) % slides.length)"
        class="absolute right-4 lg:right-8 top-1/2 transform -translate-y-1/2 w-12 h-12 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/20 transition focus:outline-none"
        aria-label="Next slide"
    >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
</section>

<!-- Feature Banners -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Cat Care Banner -->
            <a href="{{ route('shop.products') }}" class="group relative bg-gray-100 overflow-hidden flex items-center justify-center min-h-[180px] transition-all duration-300">
                <!-- Background Image -->
                <img src="{{ asset('images/banners/cat-care.png') }}" alt="Cat Care" class="absolute inset-0 w-full h-full object-cover opacity-70">
                <!-- Content -->
                <div class="relative z-10 text-center p-6">
                    <h3 class="text-2xl font-heading font-semibold text-gray-600 group-hover:text-primary-500 transition-colors duration-300 mb-1">Cat Care</h3>
                    <p class="text-gray-500 text-sm">From nutrition to health care. Everything in one place.</p>
                </div>
            </a>

            <!-- Vet Tips Banner -->
            <a href="{{ route('booking.services') }}" class="group relative bg-gray-100 overflow-hidden flex items-center justify-center min-h-[180px] transition-all duration-300">
                <!-- Background Image -->
                <img src="{{ asset('images/banners/vet-tips.png') }}" alt="Vet Tips" class="absolute inset-0 w-full h-full object-cover opacity-70">
                <!-- Content -->
                <div class="relative z-10 text-center p-6">
                    <h3 class="text-2xl font-heading font-semibold text-gray-600 group-hover:text-primary-500 transition-colors duration-300 mb-1">Vet Tips</h3>
                    <p class="text-gray-500 text-sm">Anything related to your pets furry, flying, or crawling.</p>
                </div>
            </a>

            <!-- Dog Care Banner -->
            <a href="{{ route('shop.products') }}" class="group relative bg-gray-100 overflow-hidden flex items-center justify-center min-h-[180px] transition-all duration-300">
                <!-- Background Image -->
                <img src="{{ asset('images/banners/dog-care.png') }}" alt="Dog Care" class="absolute inset-0 w-full h-full object-cover opacity-70">
                <!-- Content -->
                <div class="relative z-10 text-center p-6">
                    <h3 class="text-2xl font-heading font-semibold text-gray-600 group-hover:text-primary-500 transition-colors duration-300 mb-1">Dog Care</h3>
                    <p class="text-gray-500 text-sm">Training, nurture, or anything else. We are here for you.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-heading font-semibold text-gray-600">Shop by Category</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">Find everything your pet needs in our carefully curated categories</p>
        </div>
        <div class="flex flex-wrap justify-center gap-4">
            @foreach($categories as $category)
                <a href="{{ route('shop.products.category', $category) }}" class="group block w-28 sm:w-32 lg:w-36">
                    <div class="relative overflow-hidden bg-white aspect-square rounded-lg group-hover:shadow-lg transition-all duration-300">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <!-- Name overlay on hover -->
                        <div class="absolute inset-0 bg-primary-500/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                            <span class="text-white font-medium text-sm text-center px-2">{{ $category->name }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Products -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-heading font-semibold text-gray-600">Popular Products</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">Quality products for your beloved pets</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($products as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('shop.products') }}" class="inline-flex items-center text-primary-500 hover:text-primary-600 font-medium">
                View All Products
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Vet Services Banner -->
<section class="py-10 bg-secondary-500 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <!-- Left Content -->
            <div class="flex-1">
                <h2 class="text-2xl md:text-3xl font-heading font-bold mb-2">Expert Veterinary Care</h2>
                <p class="text-secondary-100 text-sm md:text-base">
                    Book appointments online, get digital prescriptions & manage your pet's health records.
                </p>
            </div>

            <!-- Features -->
            <div class="flex flex-wrap items-center gap-4 md:gap-6">
                <div class="flex items-center text-sm">
                    <svg class="w-5 h-5 mr-2 text-secondary-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Online Booking</span>
                </div>
                <div class="flex items-center text-sm">
                    <svg class="w-5 h-5 mr-2 text-secondary-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Digital Prescriptions</span>
                </div>
                <div class="flex items-center text-sm">
                    <svg class="w-5 h-5 mr-2 text-secondary-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Health Records</span>
                </div>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('booking.services') }}" class="flex-shrink-0 inline-flex items-center bg-white text-secondary-600 px-6 py-2.5 font-semibold hover:bg-gray-100 transition group-hover:text-primary-500">
                Book Appointment
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Brands -->
@if($brands->count() > 0)
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl md:text-4xl font-heading font-semibold text-gray-600">Trusted Brands</h2>
            <p class="text-gray-500 mt-3 max-w-2xl mx-auto">We partner with the best brands for your pets</p>
        </div>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach($brands as $brand)
                <a href="{{ route('shop.products', ['brand' => $brand->slug]) }}" class="group block w-24 sm:w-28 lg:w-32">
                    <div class="relative overflow-hidden bg-white aspect-square rounded-lg group-hover:shadow-lg transition-all duration-300">
                        @if($brand->logo)
                            <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center">
                                <span class="text-2xl font-bold text-gray-300 group-hover:scale-110 transition-transform duration-500">{{ substr($brand->name, 0, 1) }}</span>
                            </div>
                        @endif
                        <!-- Name overlay on hover -->
                        <div class="absolute inset-0 bg-secondary-500/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg">
                            <span class="text-white font-medium text-xs text-center px-1">{{ $brand->name }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
