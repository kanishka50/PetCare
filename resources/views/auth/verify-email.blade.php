@extends('layouts.auth')

@section('title', 'Verify Email')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-sm mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-6">
            <!-- Header -->
            <div class="text-center mb-6">
                <h2 class="text-xl font-heading font-bold text-gray-800">Verify Your Email</h2>
                <p class="text-gray-500 text-sm mt-1">
                    Please verify your email address by clicking on the link we sent you.
                </p>
            </div>

            <!-- Success Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-sm text-green-700">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            <!-- Info Box -->
            <div class="mb-5 p-3 rounded-lg bg-blue-50 border border-blue-200">
                <p class="text-sm text-blue-700">
                    <span class="font-medium">Check your inbox.</span> If you don't see the email, please check your spam folder.
                </p>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-2">
                <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 bg-primary-500 text-white text-sm font-semibold rounded-lg hover:bg-primary-600 focus:ring-4 focus:ring-primary-200 transition">
                        Resend Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                        Log Out
                    </button>
                </form>
            </div>

            <!-- Divider -->
            <div class="my-5 border-t border-gray-200"></div>

            <!-- Help Text -->
            <div class="text-center">
                <p class="text-sm text-gray-500 mb-2">Wrong email address?</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-primary-600 hover:text-primary-500 text-sm font-medium">
                        Sign out and register again
                    </button>
                </form>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="mt-4 text-center">
            <p class="text-sm text-gray-500">
                Having trouble?
                <a href="{{ route('contact') }}" class="text-primary-600 hover:text-primary-500 font-medium">Contact support</a>
            </p>
        </div>
    </div>
</div>
@endsection
