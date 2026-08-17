<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerOrderController extends Controller
{
    /**
     * Display all orders for the authenticated customer.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pages.orders.index', compact('orders'));
    }

    /**
     * Show detailed tracking timeline and item list for a specific order.
     */
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        $items = is_string($order->cart_items) 
            ? json_decode($order->cart_items, true) 
            : ($order->cart_items ?? []);

        return view('pages.orders.show', compact('order', 'items'));
    }

    /**
     * Cancel an order if it hasn't progressed past 'received' / 'pending'.
     */
    public function cancel(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        // Allowed to cancel only if status is pending or received
        $cancellableStatuses = ['pending', 'received'];

        if (!in_array(strtolower($order->status), $cancellableStatuses)) {
            return back()->with('error', 'This order is already being processed or completed and cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Your order #'.$order->id.' has been successfully cancelled.');
    }
}
