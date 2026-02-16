@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-sm mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-xl font-heading font-bold text-gray-800">Forgot Password?</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Enter your email and we'll send you a reset link.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="you@example.com"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-2.5 px-4 bg-primary-500 text-white text-sm font-semibold rounded-lg hover:bg-primary-600 focus:ring-4 focus:ring-primary-200 transition">
                    Send Reset Link
                </button>

                <!-- Back to Login Link -->
                <div class="mt-4 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-primary-600 font-medium">
                        &larr; Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
