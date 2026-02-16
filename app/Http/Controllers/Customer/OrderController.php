<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the customer's orders.
     */
    public function index(Request $request): View
    {
        $query = Order::where('customer_id', Auth::id())
            ->with(['items.product', 'items.variant']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search by order number
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        // Get counts for quick filters
        $counts = [
            'all' => Order::where('customer_id', Auth::id())->count(),
            'pending' => Order::where('customer_id', Auth::id())->where('status', 'pending')->count(),
            'processing' => Order::where('customer_id', Auth::id())->whereIn('status', ['confirmed', 'processing'])->count(),
            'shipped' => Order::where('customer_id', Auth::id())->where('status', 'shipped')->count(),
            'delivered' => Order::where('customer_id', Auth::id())->where('status', 'delivered')->count(),
            'cancelled' => Order::where('customer_id', Auth::id())->where('status', 'cancelled')->count(),
        ];

        return view('customer.orders.index', compact('orders', 'counts'));
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order): View
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.product.images', 'items.variant', 'customer']);

        return view('customer.orders.show', compact('order'));
    }

    /**
     * Show the cancellation form.
     */
    public function cancelForm(Order $order): View|RedirectResponse
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if order can be cancelled
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'This order cannot be cancelled.');
        }

        return view('customer.orders.cancel', compact('order'));
    }

    /**
     * Cancel the specified order.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if order can be cancelled
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'This order cannot be cancelled.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        // Restore stock for cancelled order items
        foreach ($order->items as $item) {
            if ($item->variant) {
                $item->variant->increment('stock_quantity', $item->quantity);
            }
        }

        return redirect()->route('customer.orders.index')
            ->with('success', 'Order has been cancelled successfully.');
    }

    /**
     * Track order status.
     */
    public function track(Order $order): View
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant']);

        // Define order statuses timeline
        $statuses = [
            'pending' => [
                'label' => 'Order Placed',
                'description' => 'Your order has been placed and is awaiting confirmation.',
                'icon' => 'clipboard-document-list',
            ],
            'confirmed' => [
                'label' => 'Confirmed',
                'description' => 'Your order has been confirmed and is being prepared.',
                'icon' => 'check-circle',
            ],
            'processing' => [
                'label' => 'Processing',
                'description' => 'Your order is being processed and packed.',
                'icon' => 'cog',
            ],
            'shipped' => [
                'label' => 'Shipped',
                'description' => 'Your order has been shipped and is on its way.',
                'icon' => 'truck',
            ],
            'delivered' => [
                'label' => 'Delivered',
                'description' => 'Your order has been delivered.',
                'icon' => 'home',
            ],
        ];

        return view('customer.orders.track', compact('order', 'statuses'));
    }

    /**
     * Confirm delivery of an order.
     */
    public function confirmDelivery(Order $order): RedirectResponse
    {
        // Ensure order belongs to current user
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        // Check if order can be confirmed as delivered
        if ($order->status !== 'shipped') {
            return redirect()->route('customer.orders.show', $order)
                ->with('error', 'Only shipped orders can be confirmed as delivered.');
        }

        $updateData = ['status' => 'delivered'];

        // Also mark COD orders as paid when customer confirms delivery
        if ($order->payment_method === 'cod' && $order->payment_status === 'pending') {
            $updateData['payment_status'] = 'paid';
            $updateData['paid_at'] = now();
        }

        $order->update($updateData);

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Thank you for confirming delivery of your order!');
    }
}
