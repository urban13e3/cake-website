<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Display a listing of orders with search and status filtering.
     */
    public function index(Request $request){
        $query = Order::query();

        if ($search = trim($request->input('search'))) {
            $cleanSearch = ltrim($search, '#');

            $query->where(function ($q) use ($search, $cleanSearch) {
                // ONLY search by ID if the input is actually numeric
                if (is_numeric($cleanSearch)) {
                    $q->where('id', (int)$cleanSearch);
                }
                
                // Search text fields
                $q->orWhere('customer_name', 'ILIKE', "%{$search}%")
                ->orWhere('customer_phone', 'ILIKE', "%{$search}%")
                ->orWhere('customer_email', 'ILIKE', "%{$search}%");
            });
        }

        // ... rest of your method (status filter, paginate, counts)
        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'received', 'paid', 'baking', 'ready', 'completed', 'cancelled'])) {
                $query->where('status', $status);
            }
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'all'       => Order::count(),
            'pending'  => Order::whereIn('status', ['pending', 'received'])->count(),
            'paid'      => Order::where('status', 'paid')->count(),
            'baking'    => Order::where('status', 'baking')->count(),
            'ready'     => Order::where('status', 'ready')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    /**
     * Display details for a specific order.
     */
    public function show($id)
    {
        $order = Order::with('items.cake')->findOrFail($id);

        $items = is_string($order->cart_items) ? json_decode($order->cart_items, true) : ($order->cart_items ?? []);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:received,paid,baking,ready,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', "Order #{$order->id} status updated to " . ucfirst($request->status) . "!");
    }
}