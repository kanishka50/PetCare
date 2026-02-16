<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index(): View
    {
        $cartItems = CartItem::where('customer_id', Auth::id())
            ->with(['product.category', 'variant'])
            ->get();

        // Calculate subtotal using CartItem's built-in subtotal accessor
        $subtotal = $cartItems->sum('subtotal');

        return view('shop.cart.index', compact('cartItems', 'subtotal'));
    }

    /**
     * Add item to cart.
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = ProductVariant::findOrFail($request->variant_id);

        // Validate variant belongs to product
        if ($variant->product_id !== $product->id) {
            return back()->with('error', 'Invalid product variant.');
        }

        // Check if product is active and variant has stock
        if (!$product->is_active || !$variant->is_active) {
            return back()->with('error', 'Product is not available.');
        }

        if ($variant->stock_quantity < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        // Check if item already exists in cart (same product + same variant)
        $cartItem = CartItem::where('customer_id', Auth::id())
            ->where('product_id', $product->id)
            ->where('variant_id', $variant->id)
            ->first();

        if ($cartItem) {
            // Update quantity
            $newQuantity = $cartItem->quantity + $request->quantity;
            if ($newQuantity > $variant->stock_quantity) {
                return back()->with('error', 'Cannot add more items. Insufficient stock.');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            CartItem::create([
                'customer_id' => Auth::id(),
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $item): RedirectResponse
    {
        // Ensure item belongs to current user
        if ($item->customer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        // Check stock against variant
        if ($request->quantity > $item->variant->stock_quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $item->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cart updated!');
    }

    /**
     * Remove item from cart.
     */
    public function remove(CartItem $item): RedirectResponse
    {
        // Ensure item belongs to current user
        if ($item->customer_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    /**
     * Clear entire cart.
     */
    public function clear(): RedirectResponse
    {
        CartItem::where('customer_id', Auth::id())->delete();

        return back()->with('success', 'Cart cleared!');
    }

    /**
     * Get cart count (for AJAX).
     */
    public function count(): int
    {
        return CartItem::where('customer_id', Auth::id())->sum('quantity');
    }
}
