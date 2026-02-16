@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-sm mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-xl font-heading font-bold text-gray-800">Sign In</h2>
                <p class="text-gray-500 text-sm mt-1">Enter your credentials to access your account</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="you@example.com"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mb-5">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-3.5 h-3.5 rounded border-gray-300 text-primary-500 focus:ring-primary-500">
                        <span class="ml-2 text-xs text-gray-600">Remember me</span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-xs text-primary-600 hover:text-primary-500 font-medium">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-2.5 px-4 bg-primary-500 text-white text-sm font-semibold rounded-lg hover:bg-primary-600 focus:ring-4 focus:ring-primary-200 transition">
                    Sign In
                </button>

                <!-- Register Link -->
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-500 font-semibold">
                            Create one now
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
