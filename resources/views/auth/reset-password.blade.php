@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-sm mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-xl font-heading font-bold text-gray-800">Reset Password</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Enter your new password below.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                        placeholder="you@example.com"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        placeholder="Enter your new password"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-5">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Confirm your new password"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full py-2.5 px-4 bg-primary-500 text-white text-sm font-semibold rounded-lg hover:bg-primary-600 focus:ring-4 focus:ring-primary-200 transition">
                    Reset Password
                </button>
            </form>
        </div>

        <!-- Help Text -->
        <p class="mt-4 text-center text-sm text-gray-500">
            Remember your password?
            <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-500 font-medium">Sign in</a>
        </p>
    </div>
</div>
@endsection
