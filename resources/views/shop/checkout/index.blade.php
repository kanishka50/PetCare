@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
<!-- Page Header -->
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between">
            <a href="{{ route('shop.cart') }}" class="inline-flex items-center text-gray-600 hover:text-primary-500 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Cart
            </a>
            <h1 class="text-2xl md:text-3xl font-heading font-bold text-gray-800">Checkout</h1>
            <div class="w-24"></div>
        </div>
    </div>
</section>

<div class="bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <form id="checkout-form" method="POST">
            @csrf
            <input type="hidden" name="payment_intent_id" id="payment_intent_id">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Shipping Information -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Shipping Information</h2>

                        <!-- User Info (Read-only) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                                <input type="text" value="{{ $user->name }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Account Phone</label>
                                <input type="tel" value="{{ $user->phone ?? 'Not set' }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50">
                            </div>
                        </div>

                        <!-- Delivery Address Selection -->
                        <div class="border-t pt-6">
                            <h3 class="text-md font-medium text-gray-800 mb-4">Delivery Address</h3>

                            @if($savedAddresses->count() > 0)
                                <!-- Address Type Toggle -->
                                <div class="flex space-x-4 mb-6">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="address_type" value="saved" checked
                                            class="text-primary-600 focus:ring-primary-500"
                                            onchange="toggleAddressType('saved')">
                                        <span class="ml-2 text-sm font-medium text-gray-700">Use saved address</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="address_type" value="new"
                                            class="text-primary-600 focus:ring-primary-500"
                                            onchange="toggleAddressType('new')">
                                        <span class="ml-2 text-sm font-medium text-gray-700">Enter new address</span>
                                    </label>
                                </div>

                                <!-- Saved Addresses Grid -->
                                <div id="saved-addresses-section" class="mb-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($savedAddresses as $address)
                                            <label class="relative cursor-pointer">
                                                <input type="radio" name="saved_address_id" value="{{ $address->id }}"
                                                    class="peer sr-only" {{ $address->is_default ? 'checked' : '' }}>
                                                <div class="p-4 border-2 rounded-lg peer-checked:border-primary-500 peer-checked:bg-primary-50 border-gray-200 hover:border-gray-300 transition">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                            {{ $address->label }}
                                                        </span>
                                                        @if($address->is_default)
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                                                Default
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <p class="font-medium text-gray-900 text-sm">{{ $address->recipient_name }}</p>
                                                    <p class="text-gray-600 text-sm">{{ $address->phone }}</p>
                                                    <p class="text-gray-500 text-sm mt-1">{{ $address->full_address }}</p>
                                                </div>
                                                <div class="absolute top-3 right-3 hidden peer-checked:block">
                                                    <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('customer.addresses.create') }}" class="inline-flex items-center mt-4 text-sm text-primary-600 hover:text-primary-700">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Add new address
                                    </a>
                                </div>
                            @else
                                <input type="hidden" name="address_type" value="new">
                            @endif

                            <!-- New Address Form -->
                            <div id="new-address-section" class="{{ $savedAddresses->count() > 0 ? 'hidden' : '' }}">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="shipping_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                                        <input type="tel" name="shipping_phone" id="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('shipping_phone') border-red-500 @enderror"
                                            placeholder="e.g., 077 123 4567">
                                        @error('shipping_phone')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="md:col-span-2">
                                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-1">Street Address *</label>
                                        <textarea name="shipping_address" id="shipping_address" rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('shipping_address') border-red-500 @enderror"
                                            placeholder="House number, street name, area">{{ old('shipping_address', $user->address) }}</textarea>
                                        @error('shipping_address')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="shipping_city" class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                                        <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('shipping_city') border-red-500 @enderror"
                                            placeholder="e.g., Nugegoda">
                                        @error('shipping_city')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="shipping_district" class="block text-sm font-medium text-gray-700 mb-1">District</label>
                                        <select name="shipping_district" id="shipping_district"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('shipping_district') border-red-500 @enderror">
                                            <option value="">Select District</option>
                                            @foreach($districts as $district)
                                                <option value="{{ $district }}" {{ old('shipping_district') == $district ? 'selected' : '' }}>{{ $district }}</option>
                                            @endforeach
                                        </select>
                                        @error('shipping_district')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="shipping_postal_code" class="block text-sm font-medium text-gray-700 mb-1">Postal Code *</label>
                                        <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500 @error('shipping_postal_code') border-red-500 @enderror"
                                            placeholder="e.g., 10250">
                                        @error('shipping_postal_code')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Save Address Option -->
                                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="save_address" value="1" id="save_address_checkbox"
                                            class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                                        <span class="ml-2 text-sm text-gray-700">Save this address for future orders</span>
                                    </label>
                                    <div id="address_label_field" class="mt-3 hidden">
                                        <label for="address_label" class="block text-sm font-medium text-gray-700 mb-1">Address Label</label>
                                        <select name="address_label" id="address_label"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">
                                            <option value="Home">Home</option>
                                            <option value="Work">Work</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Payment Method</h2>

                        <div class="space-y-3">
                            <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-primary-500 transition payment-method-option">
                                <input type="radio" name="payment_method" value="cod" checked class="text-primary-600 focus:ring-primary-500" onchange="togglePaymentMethod()">
                                <span class="ml-3 flex-1">
                                    <span class="block font-medium text-gray-800">Cash on Delivery</span>
                                    <span class="block text-sm text-gray-500">Pay when you receive your order</span>
                                </span>
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </label>

                            @if($stripeConfigured ?? false)
                            <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-primary-500 transition payment-method-option">
                                <input type="radio" name="payment_method" value="card" class="text-primary-600 focus:ring-primary-500" onchange="togglePaymentMethod()">
                                <span class="ml-3 flex-1">
                                    <span class="block font-medium text-gray-800">Credit/Debit Card</span>
                                    <span class="block text-sm text-gray-500">Pay securely with Stripe</span>
                                </span>
                                <div class="flex items-center space-x-1">
                                    <svg class="h-8 w-12" viewBox="0 0 50 30" fill="none">
                                        <rect width="50" height="30" rx="4" fill="#1A1F71"/>
                                        <text x="25" y="19" font-family="Arial, sans-serif" font-size="10" font-weight="bold" fill="white" text-anchor="middle">VISA</text>
                                    </svg>
                                    <svg class="h-8 w-12" viewBox="0 0 50 30" fill="none">
                                        <rect width="50" height="30" rx="4" fill="#f5f5f5"/>
                                        <circle cx="18" cy="15" r="9" fill="#EB001B"/>
                                        <circle cx="32" cy="15" r="9" fill="#F79E1B"/>
                                        <path d="M25 8.5a9 9 0 000 13 9 9 0 000-13z" fill="#FF5F00"/>
                                    </svg>
                                </div>
                            </label>
                            @endif
                        </div>

                        @if($stripeConfigured ?? false)
                        <!-- Stripe Card Element Container -->
                        <div id="card-payment-section" class="hidden mt-6">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Card Details</label>
                                <div id="card-element" class="p-3 bg-white border border-gray-300 rounded-lg"></div>
                                <div id="card-errors" class="mt-2 text-sm text-red-600" role="alert"></div>
                                <p class="mt-3 text-xs text-gray-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Your payment is secure. Card details are handled by Stripe and never stored on our servers.
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Order Notes -->
                    <div class="bg-white rounded-xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Additional Notes</h2>
                        <textarea name="notes" rows="3" placeholder="Any special instructions for delivery..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-500 focus:border-primary-500">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h2>

                        <!-- Items -->
                        <div class="divide-y divide-gray-200 mb-6">
                            @foreach($cartItems as $item)
                                <div class="py-3 flex justify-between">
                                    <div class="flex-1">
                                        <p class="text-gray-800 font-medium text-sm">{{ $item->product->name }}</p>
                                        @if($item->variant)
                                            <p class="text-primary-600 text-sm">{{ $item->variant->variant_name }}</p>
                                        @endif
                                        <p class="text-gray-500 text-sm">Qty: {{ $item->quantity }} x Rs. {{ number_format($item->unit_price, 2) }}</p>
                                        @if($item->hasDiscount())
                                            <p class="text-green-600 text-xs">-{{ number_format($item->variant->discount_percentage) }}% off</p>
                                        @endif
                                    </div>
                                    <p class="font-medium text-gray-800">Rs. {{ number_format($item->subtotal, 2) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <!-- Totals -->
                        <div class="space-y-3 border-t pt-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>Rs. {{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                @if($shipping == 0)
                                    <span class="text-green-600">FREE</span>
                                @else
                                    <span>Rs. {{ number_format($shipping, 2) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="border-t pt-4 mb-6">
                            <div class="flex justify-between text-lg font-bold text-gray-800">
                                <span>Total</span>
                                <span>Rs. {{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <button type="submit" id="submit-button"
                            class="w-full bg-primary-500 text-white py-3 rounded-lg hover:bg-primary-600 transition font-semibold disabled:bg-gray-400 disabled:cursor-not-allowed flex items-center justify-center">
                            <span id="button-text">Place Order</span>
                            <svg id="spinner" class="hidden animate-spin h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>

                        <p class="mt-4 text-center text-sm text-gray-500">
                            By placing this order, you agree to our Terms & Conditions
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<!-- Stripe.js -->
<script src="https://js.stripe.com/v3/"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('checkout-form');
    const submitButton = document.getElementById('submit-button');
    const buttonText = document.getElementById('button-text');
    const spinner = document.getElementById('spinner');
    const cardErrors = document.getElementById('card-errors');
    const cardPaymentSection = document.getElementById('card-payment-section');
    const totalAmount = {{ $total }};

    // Initialize Stripe
    const stripePublishableKey = '{{ $stripePublishableKey ?? '' }}';
    let stripe = null;
    let elements = null;
    let cardElement = null;

    if (stripePublishableKey) {
        stripe = Stripe(stripePublishableKey);
        elements = stripe.elements();

        // Create card element with custom styling
        const style = {
            base: {
                color: '#32325d',
                fontFamily: '"Inter", "Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#dc2626',
                iconColor: '#dc2626'
            }
        };

        cardElement = elements.create('card', {
            style: style,
            hidePostalCode: true
        });
        cardElement.mount('#card-element');

        // Handle card element errors
        cardElement.on('change', function(event) {
            if (event.error) {
                cardErrors.textContent = event.error.message;
            } else {
                cardErrors.textContent = '';
            }
        });
    }

    // Toggle payment method sections
    window.togglePaymentMethod = function() {
        const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;

        if (selectedMethod === 'card') {
            cardPaymentSection.classList.remove('hidden');
            buttonText.textContent = 'Pay Rs. ' + totalAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        } else {
            cardPaymentSection.classList.add('hidden');
            buttonText.textContent = 'Place Order';
        }
    };

    // Toggle address type
    window.toggleAddressType = function(type) {
        const savedSection = document.getElementById('saved-addresses-section');
        const newSection = document.getElementById('new-address-section');

        if (type === 'saved') {
            savedSection?.classList.remove('hidden');
            newSection?.classList.add('hidden');
        } else {
            savedSection?.classList.add('hidden');
            newSection?.classList.remove('hidden');
        }
    };

    // Toggle address label field
    document.getElementById('save_address_checkbox')?.addEventListener('change', function() {
        const labelField = document.getElementById('address_label_field');
        if (this.checked) {
            labelField.classList.remove('hidden');
        } else {
            labelField.classList.add('hidden');
        }
    });

    // Handle form submission
    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

        // Disable submit button
        submitButton.disabled = true;
        spinner.classList.remove('hidden');

        if (paymentMethod === 'card') {
            await handleCardPayment();
        } else {
            await handleOtherPayment();
        }
    });

    async function handleCardPayment() {
        if (!stripe || !cardElement) {
            showError('Stripe is not properly initialized. Please refresh the page.');
            resetButton();
            return;
        }

        try {
            // Step 1: Create Payment Intent on server
            const intentResponse = await fetch('{{ route("shop.checkout.payment-intent") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });

            const intentData = await intentResponse.json();

            if (intentData.error) {
                showError(intentData.error);
                resetButton();
                return;
            }

            // Step 2: Confirm payment with Stripe
            const { error, paymentIntent } = await stripe.confirmCardPayment(intentData.clientSecret, {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: '{{ $user->name }}',
                        email: '{{ $user->email }}',
                    },
                },
            });

            if (error) {
                showError(error.message);
                resetButton();
                return;
            }

            if (paymentIntent.status === 'succeeded') {
                // Step 3: Submit order to server with payment intent ID
                document.getElementById('payment_intent_id').value = paymentIntent.id;
                await submitOrder();
            } else {
                showError('Payment was not successful. Please try again.');
                resetButton();
            }
        } catch (error) {
            console.error('Payment error:', error);
            showError('An error occurred during payment. Please try again.');
            resetButton();
        }
    }

    async function handleOtherPayment() {
        await submitOrder();
    }

    async function submitOrder() {
        const formData = new FormData(form);

        try {
            const response = await fetch('{{ route("shop.checkout.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: formData,
            });

            const data = await response.json();

            if (data.success && data.redirect) {
                window.location.href = data.redirect;
            } else if (data.error) {
                showError(data.error);
                resetButton();
            } else {
                // For non-JSON responses (form redirect)
                form.action = '{{ route("shop.checkout.store") }}';
                form.submit();
            }
        } catch (error) {
            // If JSON parsing fails, submit form normally
            form.action = '{{ route("shop.checkout.store") }}';
            form.submit();
        }
    }

    function showError(message) {
        cardErrors.textContent = message;
        cardErrors.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetButton() {
        submitButton.disabled = false;
        spinner.classList.add('hidden');
    }
});
</script>
@endpush
@endsection
