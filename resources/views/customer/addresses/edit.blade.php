@extends('layouts.customer')

@section('title', 'Edit Address')

@section('content')
<!-- Header -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Address</h1>
        <p class="text-gray-600 mt-1">Update your delivery address details</p>
    </div>
    <a href="{{ route('customer.addresses.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 transition font-medium text-sm">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Addresses
    </a>
</div>

<form action="{{ route('customer.addresses.update', $address) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Address Label & Recipient -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Recipient Details
        </h2>

        <div class="space-y-4">
            <!-- Label -->
            <div>
                <label for="label" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Address Label <span class="text-red-500">*</span>
                </label>
                <select name="label" id="label"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm bg-white @error('label') border-red-500 @enderror">
                    <option value="Home" {{ old('label', $address->label) == 'Home' ? 'selected' : '' }}>Home</option>
                    <option value="Work" {{ old('label', $address->label) == 'Work' ? 'selected' : '' }}>Work</option>
                    <option value="Office" {{ old('label', $address->label) == 'Office' ? 'selected' : '' }}>Office</option>
                    <option value="Other" {{ old('label', $address->label) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('label')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Recipient Name & Phone -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="recipient_name" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Recipient Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name', $address->recipient_name) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('recipient_name') border-red-500 @enderror"
                        placeholder="Full name of the recipient">
                    @error('recipient_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">
                        Phone Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 -translate-y-1/2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $address->phone) }}"
                            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('phone') border-red-500 @enderror"
                            placeholder="e.g., 077 123 4567">
                    </div>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!-- Address Details -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Address Details
        </h2>

        <div class="space-y-4">
            <!-- Street Address -->
            <div>
                <label for="address_line" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Street Address <span class="text-red-500">*</span>
                </label>
                <input type="text" name="address_line" id="address_line" value="{{ old('address_line', $address->address_line) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('address_line') border-red-500 @enderror"
                    placeholder="House number, street name, area">
                @error('address_line')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- City & District -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700 mb-1.5">
                        City <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="city" id="city" value="{{ old('city', $address->city) }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('city') border-red-500 @enderror"
                        placeholder="e.g., Nugegoda">
                    @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="district" class="block text-sm font-medium text-gray-700 mb-1.5">
                        District <span class="text-red-500">*</span>
                    </label>
                    <select name="district" id="district"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm bg-white @error('district') border-red-500 @enderror">
                        <option value="">Select District</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}" {{ old('district', $address->district) == $district ? 'selected' : '' }}>{{ $district }}</option>
                        @endforeach
                    </select>
                    @error('district')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Postal Code -->
            <div class="md:w-1/2">
                <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1.5">
                    Postal Code <span class="text-gray-400 font-normal">(Optional)</span>
                </label>
                <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $address->postal_code) }}"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition text-sm @error('postal_code') border-red-500 @enderror"
                    placeholder="e.g., 10250">
                @error('postal_code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <!-- Settings -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Settings
        </h2>

        @if($address->is_default)
            <div class="flex items-center gap-3 p-3 bg-secondary-50 rounded-lg">
                <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-sm text-secondary-700 font-medium">This is your default delivery address</span>
                <input type="hidden" name="is_default" value="1">
            </div>
        @else
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="is_default" value="1" {{ old('is_default', $address->is_default) ? 'checked' : '' }}
                    class="w-5 h-5 text-primary-500 border-gray-300 rounded focus:ring-primary-500 transition">
                <span class="ml-3 text-sm text-gray-700">Set as default delivery address</span>
            </label>
            <p class="text-gray-400 text-xs mt-1 ml-8">This address will be pre-selected during checkout</p>
        @endif
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit" class="flex-1 bg-primary-500 text-white py-2.5 rounded-lg hover:bg-primary-600 transition font-medium flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Update Address
        </button>
        <a href="{{ route('customer.addresses.index') }}" class="flex-1 text-center bg-gray-100 text-gray-700 py-2.5 rounded-lg hover:bg-gray-200 transition font-medium flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Cancel
        </a>
    </div>
</form>
@endsection
