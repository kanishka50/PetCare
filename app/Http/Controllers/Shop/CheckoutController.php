<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Customer\AddressController;
use App\Models\CartItem;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\StripePaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;

class CheckoutController extends Controller
{
    public function __construct(
        protected StripePaymentService $stripeService
    ) {}

    /**
     * Display the checkout page.
     */
    public function index(): View|RedirectResponse
    {
        $cartItems = CartItem::where('customer_id', Auth::id())
            ->with(['product.category', 'variant'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.cart')->with('error', 'Your cart is empty.');
        }

        // Check stock availability using variant
        foreach ($cartItems as $item) {
            if (!$item->isAvailable()) {
                return redirect()->route('shop.cart')
                    ->with('error', "Insufficient stock for {$item->product->name}. Please update your cart.");
            }
        }

        // Calculate using CartItem's subtotal accessor
        $subtotal = $cartItems->sum('subtotal');
        $shipping = $this->calculateShipping($subtotal);
        $total = $subtotal + $shipping;

        $user = Auth::user();

        // Get saved addresses for the user
        $savedAddresses = CustomerAddress::where('customer_id', Auth::id())
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get districts for manual entry form
        $districts = AddressController::$districts;

        // Stripe publishable key for the frontend
        $stripePublishableKey = config('stripe.publishable_key');
        $stripeConfigured = $this->stripeService->isConfigured() && !empty($stripePublishableKey);

        return view('shop.checkout.index', compact(
            'cartItems',
            'subtotal',
            'shipping',
            'total',
            'user',
            'savedAddresses',
            'districts',
            'stripePublishableKey',
            'stripeConfigured'
        ));
    }

    /**
     * Create Payment Intent for Stripe card payment.
     */
    public function createPaymentIntent(Request $request): JsonResponse
    {
        $cartItems = CartItem::where('customer_id', Auth::id())
            ->with(['product', 'variant'])
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Your cart is empty.'], 400);
        }

        // Verify stock using variant
        foreach ($cartItems as $item) {
            if (!$item->isAvailable()) {
                return response()->json([
                    'error' => "Insufficient stock for {$item->product->name}."
                ], 400);
            }
        }

        $subtotal = $cartItems->sum('subtotal');
        $shipping = $this->calculateShipping($subtotal);
        $total = $subtotal + $shipping;

        try {
            // Create Payment Intent with amount in smallest currency unit
            $paymentIntent = $this->stripeService->createPaymentIntent(
                StripePaymentService::toSmallestUnit($total),
                [
                    'customer_id' => Auth::id(),
                    'customer_email' => Auth::user()->email,
                ]
            );

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
                'paymentIntentId' => $paymentIntent->id,
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Failed to create payment intent', [
                'error' => $e->getMessage(),
                'customer_id' => Auth::id(),
            ]);

            return response()->json([
                'error' => 'Failed to initialize payment. Please try again.'
            ], 500);
        }
    }

    /**
     * Process the checkout.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        // Common validation
        $baseRules = [
            'payment_method' => 'required|in:cod,card',
            'notes' => 'nullable|string|max:500',
        ];

        // Validate address based on type
        $addressType = $request->input('address_type', 'new');

        if ($addressType === 'saved') {
            $request->validate(array_merge($baseRules, [
                'saved_address_id' => 'required|exists:customer_addresses,id',
            ]));

            // Get the saved address and verify ownership
            $savedAddress = CustomerAddress::where('id', $request->saved_address_id)
                ->where('customer_id', Auth::id())
                ->firstOrFail();

            $fullAddress = $savedAddress->full_address;
            $deliveryPhone = $savedAddress->phone;
        } else {
            $request->validate(array_merge($baseRules, [
                'shipping_address' => 'required|string|max:500',
                'shipping_city' => 'required|string|max:100',
                'shipping_district' => 'nullable|string|max:100',
                'shipping_postal_code' => 'required|string|max:20',
                'shipping_phone' => 'required|string|max:20',
                'save_address' => 'boolean',
                'address_label' => 'nullable|string|max:50',
            ]));

            // Build full delivery address
            $addressParts = [$request->shipping_address, $request->shipping_city];
            if ($request->shipping_district) {
                $addressParts[] = $request->shipping_district;
            }
            $addressParts[] = $request->shipping_postal_code;
            $fullAddress = implode(', ', $addressParts);
            $deliveryPhone = $request->shipping_phone;

            // Optionally save the new address
            if ($request->boolean('save_address')) {
                $existingCount = CustomerAddress::where('customer_id', Auth::id())->count();

                CustomerAddress::create([
                    'customer_id' => Auth::id(),
                    'label' => $request->address_label ?: 'Home',
                    'recipient_name' => Auth::user()->name,
                    'phone' => $request->shipping_phone,
                    'address_line' => $request->shipping_address,
                    'city' => $request->shipping_city,
                    'district' => $request->shipping_district,
                    'postal_code' => $request->shipping_postal_code,
                    'is_default' => $existingCount === 0,
                ]);
            }
        }

        // For card payments, validate payment intent
        if ($request->payment_method === 'card') {
            $request->validate([
                'payment_intent_id' => 'required|string',
            ]);

            // Verify payment was successful with Stripe
            if (!$this->stripeService->confirmPaymentSuccess($request->payment_intent_id)) {
                return $this->respondWithError(
                    'Payment was not successful. Please try again.',
                    $request
                );
            }
        }

        $cartItems = CartItem::where('customer_id', Auth::id())
            ->with(['product', 'variant'])
            ->get();

        if ($cartItems->isEmpty()) {
            return $this->respondWithError('Your cart is empty.', $request);
        }

        // Verify stock again using variant
        foreach ($cartItems as $item) {
            if (!$item->isAvailable()) {
                return $this->respondWithError(
                    "Insufficient stock for {$item->product->name}.",
                    $request
                );
            }
        }

        $subtotal = $cartItems->sum('subtotal');
        $shipping = $this->calculateShipping($subtotal);
        $total = $subtotal + $shipping;

        try {
            DB::beginTransaction();

            // Determine payment status based on method
            $paymentStatus = $request->payment_method === 'card' ? 'paid' : 'pending';

            // Create order
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => Auth::id(),
                'status' => 'pending',
                'payment_status' => $paymentStatus,
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'delivery_fee' => $shipping,
                'total_amount' => $total,
                'delivery_address' => $fullAddress,
                'delivery_phone' => $deliveryPhone,
                'delivery_notes' => $request->notes,
                'stripe_payment_intent_id' => $request->payment_method === 'card' ? $request->payment_intent_id : null,
                'stripe_charge_id' => $request->payment_method === 'card' ? $this->stripeService->getChargeId($request->payment_intent_id) : null,
                'paid_at' => $request->payment_method === 'card' ? now() : null,
            ]);

            // Create order items and update stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->product->name,
                    'variant_name' => $item->variant->variant_name ?? null,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                ]);

                // Reduce stock from variant
                $item->variant->decrementStock($item->quantity);
            }

            // Clear cart
            CartItem::where('customer_id', Auth::id())->delete();

            DB::commit();

            Log::info('Order created successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'payment_method' => $request->payment_method,
                'total' => $total,
            ]);

            // Return JSON for AJAX card payments, redirect for others
            if ($request->expectsJson() || $request->payment_method === 'card') {
                return response()->json([
                    'success' => true,
                    'redirect' => route('shop.checkout.success', $order),
                    'order_number' => $order->order_number,
                ]);
            }

            return redirect()->route('shop.checkout.success', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'customer_id' => Auth::id(),
            ]);

            // If card payment, try to cancel the payment intent
            if ($request->payment_method === 'card' && $request->payment_intent_id) {
                $this->stripeService->cancelPaymentIntent($request->payment_intent_id);
            }

            return $this->respondWithError(
                'An error occurred while processing your order. Please try again.',
                $request
            );
        }
    }

    /**
     * Display order success page.
     */
    public function success(Order $order): View
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant']);

        return view('shop.checkout.success', compact('order'));
    }

    /**
     * Calculate shipping fee.
     */
    private function calculateShipping(float $subtotal): float
    {
        // Free shipping over Rs. 5000
        if ($subtotal >= 5000) {
            return 0;
        }

        // Standard shipping fee
        return 350;
    }

    /**
     * Generate unique order number.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    /**
     * Return error response based on request type.
     */
    private function respondWithError(string $message, Request $request): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => $message], 400);
        }

        return redirect()->route('shop.cart')->with('error', $message);
    }
}
