<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PetCare') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts - Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50" x-data="{ mobileMenuOpen: false, mobileSidebarOpen: false, cartOpen: false }">
    <!-- Top Bar -->
    <div class="bg-dark text-white text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-2">
                <div class="flex items-center space-x-4">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        +94 11 234 5678
                    </span>
                    <span class="hidden md:flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        info@petcare.lk
                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="hidden md:inline">Free delivery on orders over Rs. 5,000</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <svg viewBox="0 0 160 40" class="h-10 w-auto" xmlns="http://www.w3.org/2000/svg">
                            <!-- Paw Icon -->
                            <g transform="translate(2, 4)">
                                <!-- Main pad -->
                                <ellipse cx="16" cy="22" rx="9" ry="8" fill="#EF4444"/>
                                <!-- Toe pads -->
                                <circle cx="8" cy="10" r="5" fill="#EF4444"/>
                                <circle cx="24" cy="10" r="5" fill="#EF4444"/>
                                <circle cx="4" cy="18" r="4" fill="#EF4444"/>
                                <circle cx="28" cy="18" r="4" fill="#EF4444"/>
                            </g>
                            <!-- Text: Pet -->
                            <text x="42" y="28" font-family="Poppins, sans-serif" font-size="22" font-weight="700" fill="#0F172A">Pet</text>
                            <!-- Text: Care -->
                            <text x="82" y="28" font-family="Poppins, sans-serif" font-size="22" font-weight="700" fill="#EF4444">Care</text>
                        </svg>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-500 font-medium transition {{ request()->routeIs('home') ? 'text-primary-500' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('shop.products') }}" class="text-gray-700 hover:text-primary-500 font-medium transition {{ request()->routeIs('shop.products*') ? 'text-primary-500' : '' }}">
                        Products
                    </a>
                    <a href="{{ route('booking.services') }}" class="text-gray-700 hover:text-primary-500 font-medium transition {{ request()->routeIs('booking.*') ? 'text-primary-500' : '' }}">
                        Book Appointment
                    </a>
                    <a href="#" class="text-gray-700 hover:text-primary-500 font-medium transition">
                        Contact
                    </a>
                </div>

                <!-- Right Side - Cart & Account -->
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <form action="{{ route('shop.products') }}" method="GET" class="hidden lg:block">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                                class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm">
                            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </form>

                    <!-- Cart -->
                    @auth
                        <button @click="cartOpen = true" class="relative p-2 text-gray-600 hover:text-primary-500 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            @php
                                $cartCount = \App\Models\CartItem::where('customer_id', auth()->id())->sum('quantity');
                            @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-1 -right-1 bg-primary-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                                </span>
                            @endif
                        </button>
                    @endauth

                    <!-- Account -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-gray-700 hover:text-primary-500 font-medium transition">
                                <div class="h-8 w-8 rounded-full bg-primary-100 flex items-center justify-center mr-2">
                                    <span class="text-primary-700 font-semibold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                </div>
                                <span class="hidden md:inline">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-2 w-44 rounded-lg shadow-md py-1.5 bg-white border border-gray-100 z-50">
                                <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600">My Dashboard</a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-red-50 hover:text-red-600">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-500 font-medium transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="bg-primary-500 text-white px-5 py-2 rounded-full hover:bg-primary-600 transition font-medium shadow-md hover:shadow-lg">
                            Register
                        </a>
                    @endauth

                    <!-- Mobile menu button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden bg-white border-t">
            <div class="px-4 py-4 space-y-2">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-primary-500">Home</a>
                <a href="{{ route('shop.products') }}" class="block py-2 text-gray-700 hover:text-primary-500">Products</a>
                <a href="{{ route('booking.services') }}" class="block py-2 text-gray-700 hover:text-primary-500">Book Appointment</a>
                <a href="#" class="block py-2 text-gray-700 hover:text-primary-500">Contact</a>
                <hr class="my-2">
                <a href="{{ route('customer.dashboard') }}" class="block py-2 text-primary-500 font-medium">My Dashboard</a>
                <a href="{{ route('customer.orders.index') }}" class="block py-2 text-gray-700 hover:text-primary-500">My Orders</a>
                <a href="{{ route('customer.pets.index') }}" class="block py-2 text-gray-700 hover:text-primary-500">My Pets</a>
                <a href="{{ route('customer.appointments.index') }}" class="block py-2 text-gray-700 hover:text-primary-500">My Appointments</a>
                <a href="{{ route('customer.addresses.index') }}" class="block py-2 text-gray-700 hover:text-primary-500">Saved Addresses</a>
                <a href="{{ route('customer.profile.edit') }}" class="block py-2 text-gray-700 hover:text-primary-500">My Profile</a>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 relative" role="alert">
            <div class="max-w-7xl mx-auto">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 relative" role="alert">
            <div class="max-w-7xl mx-auto">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Layout with Sidebar -->
    <div class="flex min-h-screen">
        <!-- Desktop Sidebar -->
        <div class="hidden lg:block flex-shrink-0">
            @include('customer.partials.sidebar')
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-x-hidden">
            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <div class="mb-4">
                        <svg viewBox="0 0 160 40" class="h-10 w-auto" xmlns="http://www.w3.org/2000/svg">
                            <!-- Paw Icon -->
                            <g transform="translate(2, 4)">
                                <!-- Main pad -->
                                <ellipse cx="16" cy="22" rx="9" ry="8" fill="#EF4444"/>
                                <!-- Toe pads -->
                                <circle cx="8" cy="10" r="5" fill="#EF4444"/>
                                <circle cx="24" cy="10" r="5" fill="#EF4444"/>
                                <circle cx="4" cy="18" r="4" fill="#EF4444"/>
                                <circle cx="28" cy="18" r="4" fill="#EF4444"/>
                            </g>
                            <!-- Text: Pet -->
                            <text x="42" y="28" font-family="Poppins, sans-serif" font-size="22" font-weight="700" fill="#FFFFFF">Pet</text>
                            <!-- Text: Care -->
                            <text x="82" y="28" font-family="Poppins, sans-serif" font-size="22" font-weight="700" fill="#EF4444">Care</text>
                        </svg>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Your one-stop destination for all pet needs. Quality products and expert veterinary care for your beloved pets.
                    </p>
                    <!-- Social Links -->
                    <div class="flex space-x-3 mt-4">
                        <a href="#" class="w-8 h-8 bg-dark-light rounded-full flex items-center justify-center hover:bg-primary-500 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 bg-dark-light rounded-full flex items-center justify-center hover:bg-primary-500 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 bg-dark-light rounded-full flex items-center justify-center hover:bg-primary-500 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-heading font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('shop.products') }}" class="hover:text-primary-400 transition">Products</a></li>
                        <li><a href="{{ route('booking.services') }}" class="hover:text-primary-400 transition">Book Appointment</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Pet Care Tips</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h3 class="text-lg font-heading font-semibold mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-primary-400 transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">Returns & Refunds</a></li>
                        <li><a href="#" class="hover:text-primary-400 transition">FAQs</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-heading font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            123 Pet Street, Colombo 05
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            +94 11 234 5678
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            info@petcare.lk
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-dark-light mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} PetCare. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    @include('shop.partials.cart-sidebar')

    <!-- AI Chat Widget -->
    @include('components.chat-widget')

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Page-specific scripts -->
    @stack('scripts')
</body>
</html>
