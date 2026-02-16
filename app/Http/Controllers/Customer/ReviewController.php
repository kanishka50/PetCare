<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the customer's reviews.
     */
    public function index()
    {
        $reviews = ProductReview::where('customer_id', Auth::id())
            ->with(['product', 'order'])
            ->latest()
            ->paginate(10);

        return view('customer.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new review.
     */
    public function create(Request $request)
    {
        $orderId = $request->query('order_id');
        $productId = $request->query('product_id');

        // Validate that we have both order and product
        if (!$orderId || !$productId) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'Invalid review request.');
        }

        // Get the order and verify ownership
        $order = Order::where('id', $orderId)
            ->where('customer_id', Auth::id())
            ->where('status', 'delivered')
            ->first();

        if (!$order) {
            return redirect()->route('customer.orders.index')
                ->with('error', 'You can only review products from delivered orders.');
        }

        // Get the product
        $product = Product::findOrFail($productId);

        // Check if product was part of this order
        $orderItem = $order->items()->where('product_id', $productId)->first();
        if (!$orderItem) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'This product was not part of your order.');
        }

        // Check if already reviewed
        $existingReview = ProductReview::where('customer_id', Auth::id())
            ->where('product_id', $productId)
            ->where('order_id', $orderId)
            ->first();

        if ($existingReview) {
            return redirect()->route('customer.reviews.edit', $existingReview)
                ->with('info', 'You have already reviewed this product. You can edit your review below.');
        }

        return view('customer.reviews.create', compact('order', 'product', 'orderItem'));
    }

    /**
     * Store a newly created review.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Verify order ownership and status
        $order = Order::where('id', $validated['order_id'])
            ->where('customer_id', Auth::id())
            ->where('status', 'delivered')
            ->firstOrFail();

        // Verify product was part of this order
        $orderItem = $order->items()->where('product_id', $validated['product_id'])->first();
        if (!$orderItem) {
            return back()->with('error', 'This product was not part of your order.');
        }

        // Check for existing review
        $existingReview = ProductReview::where('customer_id', Auth::id())
            ->where('product_id', $validated['product_id'])
            ->where('order_id', $validated['order_id'])
            ->first();

        if ($existingReview) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'You have already reviewed this product.');
        }

        // Create the review
        ProductReview::create([
            'customer_id' => Auth::id(),
            'product_id' => $validated['product_id'],
            'order_id' => $validated['order_id'],
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Thank you for your review!');
    }

    /**
     * Show the form for editing a review.
     */
    public function edit(ProductReview $review)
    {
        // Verify ownership
        if ($review->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable (7 days)
        if (!$review->canBeEdited()) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'Reviews can only be edited within 7 days of submission.');
        }

        $review->load(['product', 'order']);

        return view('customer.reviews.edit', compact('review'));
    }

    /**
     * Update the review.
     */
    public function update(Request $request, ProductReview $review)
    {
        // Verify ownership
        if ($review->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable
        if (!$review->canBeEdited()) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'Reviews can only be edited within 7 days of submission.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($validated);

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Your review has been updated.');
    }

    /**
     * Delete a review.
     */
    public function destroy(ProductReview $review)
    {
        // Verify ownership
        if ($review->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if still editable (can only delete within 7 days)
        if (!$review->canBeEdited()) {
            return redirect()->route('customer.reviews.index')
                ->with('error', 'Reviews can only be deleted within 7 days of submission.');
        }

        $review->delete();

        return redirect()->route('customer.reviews.index')
            ->with('success', 'Your review has been deleted.');
    }
}
