<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\Shop\ProductController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// ==========================================================================
// PUBLIC ROUTES (No authentication required)
// ==========================================================================

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Contact Page
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Shop - Product Catalog (Public)
Route::get('/products', [ProductController::class, 'index'])->name('shop.products');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('shop.products.show');
Route::get('/category/{category}', [ProductController::class, 'category'])->name('shop.products.category');

// ==========================================================================
// APPOINTMENT BOOKING - SERVICE-FIRST FLOW
// ==========================================================================

// Public booking pages (no auth required to browse)
Route::get('/booking/services', [BookingController::class, 'services'])->name('booking.services');
Route::get('/booking/vets', [BookingController::class, 'vets'])->name('booking.vets');

// Protected booking pages (auth required to select date/pet and book)
Route::middleware(['auth', 'verified'])->prefix('booking')->name('booking.')->group(function () {
    Route::get('/schedule', [BookingController::class, 'schedule'])->name('schedule');
    Route::post('/schedule', [BookingController::class, 'storeSchedule'])->name('schedule.store');
    Route::get('/confirm', [BookingController::class, 'confirm'])->name('confirm');
    Route::post('/store', [BookingController::class, 'store'])->name('store');
    Route::get('/success/{appointment}', [BookingController::class, 'success'])->name('success');
    Route::get('/available-dates', [BookingController::class, 'getAvailableDates'])->name('available-dates');
});

// Stripe Webhook (must be outside CSRF protection)
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

// ==========================================================================
// AUTHENTICATED SHOP ROUTES (Requires login)
// ==========================================================================

Route::middleware(['auth', 'verified'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('shop.cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('shop.cart.add');
    Route::put('/cart/{item}', [CartController::class, 'update'])->name('shop.cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('shop.cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('shop.cart.clear');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('shop.checkout');
    Route::post('/checkout/create-payment-intent', [CheckoutController::class, 'createPaymentIntent'])->name('shop.checkout.payment-intent');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('shop.checkout.store');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('shop.checkout.success');
});

// ==========================================================================
// INCLUDE ROUTE FILES
// ==========================================================================

// Authentication Routes (Login, Register, Password Reset, Email Verification)
require __DIR__.'/auth.php';

// Admin Panel Routes
require __DIR__.'/admin.php';

// Staff Panel Routes
require __DIR__.'/staff.php';

// Veterinarian Panel Routes
require __DIR__.'/vet.php';

// Customer Routes (Profile, Pets, Orders, Appointments, Cart, Checkout)
require __DIR__.'/customer.php';
