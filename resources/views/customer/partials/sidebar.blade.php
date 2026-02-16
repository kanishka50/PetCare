<!-- Customer Dashboard Sidebar -->
<aside class="w-64 bg-white shadow-sm min-h-screen border-r border-gray-100">
    <!-- User Profile Section -->
    <div class="p-6 border-b border-gray-100">
        <div class="flex items-center space-x-3">
            <div class="h-12 w-12 rounded-full bg-primary-100 flex items-center justify-center">
                <span class="text-primary-700 font-bold text-lg">{{ substr(Auth::user()->name, 0, 1) }}</span>
            </div>
            <div>
                <p class="font-semibold text-dark">{{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="p-4 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('customer.dashboard') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.dashboard') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.dashboard') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Dashboard
        </a>

        <!-- Orders -->
        <a href="{{ route('customer.orders.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.orders.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.orders.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            My Orders
            @php
                $pendingOrdersCount = \App\Models\Order::where('customer_id', auth()->id())
                    ->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped'])
                    ->count();
            @endphp
            @if($pendingOrdersCount > 0)
                <span class="ml-auto bg-primary-100 text-primary-700 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $pendingOrdersCount }}</span>
            @endif
        </a>

        <!-- Appointments -->
        <a href="{{ route('customer.appointments.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.appointments.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.appointments.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            Appointments
            @php
                $upcomingAppointmentsCount = \App\Models\Appointment::where('customer_id', auth()->id())
                    ->where('appointment_date', '>=', now()->toDateString())
                    ->where('status', 'booked')
                    ->count();
            @endphp
            @if($upcomingAppointmentsCount > 0)
                <span class="ml-auto bg-secondary-100 text-secondary-700 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $upcomingAppointmentsCount }}</span>
            @endif
        </a>

        <!-- My Pets -->
        <a href="{{ route('customer.pets.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.pets.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.pets.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            My Pets
        </a>

        <!-- Saved Addresses -->
        <a href="{{ route('customer.addresses.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.addresses.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.addresses.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Saved Addresses
        </a>

        <!-- Divider -->
        <div class="border-t border-gray-100 my-4"></div>

        <!-- Reviews Section Label -->
        <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">My Reviews</p>

        <!-- Product Reviews -->
        <a href="{{ route('customer.reviews.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.reviews.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.reviews.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
            Product Reviews
        </a>

        <!-- Vet Reviews -->
        <a href="{{ route('customer.vet-reviews.index') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.vet-reviews.*') ? 'bg-secondary-50 text-secondary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.vet-reviews.*') ? 'text-secondary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            Vet Reviews
        </a>

        <!-- Divider -->
        <div class="border-t border-gray-100 my-4"></div>

        <!-- My Profile -->
        <a href="{{ route('customer.profile.edit') }}"
            class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition {{ request()->routeIs('customer.profile.*') ? 'bg-primary-50 text-primary-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 mr-3 {{ request()->routeIs('customer.profile.*') ? 'text-primary-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            My Profile
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg text-gray-600 hover:bg-red-50 hover:text-red-600 transition">
                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Log Out
            </button>
        </form>
    </nav>
</aside>
