<?php

use App\Http\Controllers\Customer\AddressController;
use App\Http\Controllers\Customer\AppointmentController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PetController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\ReviewController;
use App\Http\Controllers\Customer\VetReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
|
| Routes for customer area: profile, pets, orders, appointments,
| prescriptions, reviews, cart, checkout.
|
*/

// Protected customer routes (requires authentication and email verification)
Route::middleware(['auth', 'verified'])->group(function () {

    // Customer Dashboard
    Route::get('/my/dashboard', [DashboardController::class, 'index'])->name('customer.dashboard');

    // Profile Management (prefix: /my)
    Route::prefix('my')->name('customer.')->group(function () {

        // Profile
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        // Address Management
        Route::resource('addresses', AddressController::class)->except(['show']);
        Route::patch('/addresses/{address}/set-default', [AddressController::class, 'setDefault'])->name('addresses.set-default');

        // Pets Management
        Route::resource('pets', PetController::class)->except(['show']);

        // Orders
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/track', [OrderController::class, 'track'])->name('orders.track');
        Route::get('/orders/{order}/cancel', [OrderController::class, 'cancelForm'])->name('orders.cancel');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel.store');
        Route::post('/orders/{order}/confirm-delivery', [OrderController::class, 'confirmDelivery'])->name('orders.confirm-delivery');

        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::get('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancelForm'])->name('appointments.cancel');
        Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel.store');

        // Prescriptions
        // Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        // Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');

        // Product Reviews
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        // Vet Reviews
        Route::get('/vet-reviews', [VetReviewController::class, 'index'])->name('vet-reviews.index');
        Route::get('/vet-reviews/create', [VetReviewController::class, 'create'])->name('vet-reviews.create');
        Route::post('/vet-reviews', [VetReviewController::class, 'store'])->name('vet-reviews.store');
        Route::get('/vet-reviews/{vetReview}/edit', [VetReviewController::class, 'edit'])->name('vet-reviews.edit');
        Route::put('/vet-reviews/{vetReview}', [VetReviewController::class, 'update'])->name('vet-reviews.update');
        Route::delete('/vet-reviews/{vetReview}', [VetReviewController::class, 'destroy'])->name('vet-reviews.destroy');

    });

    // Cart
    // Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    // Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    // Route::put('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    // Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    // Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    // Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

});
