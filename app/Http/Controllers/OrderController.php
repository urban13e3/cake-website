<?php

namespace App\Http\Controllers;

use App\Models\Cake; 
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    public function store(Request $request){
    // Block unauthenticated guest at the controller level
    if (!auth()->check()){
        return response()->json([
            'success'=>false,
            'message'=>'Please log in to complete your checkout.'
        ], 401);
    }

        $validated = $request->validate([
            'name' =>'required|string|max:255',
            'email'=> 'required|email|max:255',
            'phone'=>'required|string|max:20',
            'address'=>'required|string'
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)){
            return response()->json(['success'=>false, 'message'=>'Your cart is completely empty'], 400);
        }

        $subtotal = 0;
        foreach($cart as $item){
            $subtotal += $item['price'] * $item['quantity'];
        }

        // 1. Verify availability for every item in the cart basket
        foreach ($cart as $item) {
            // 🌟 Look up the ID inside the item array safely (handles 'id' or 'cake_id')
            $realCakeId = $item['id'] ?? $item['cake_id'] ?? null;
            
            $cake = Cake::find($realCakeId);
            
            if (!$cake || $cake->stock < $item['quantity']) {
                return response()->json([
                    'success' => false, 
                    'message' => "Stock mismatch for " . ($cake ? $cake->name : 'an item') . ". Only " . ($cake ? $cake->stock : 0) . " left."
                ], 400);
            }
        }

        // 2. Loop again to safely decrement the values now that we verified everything
        foreach ($cart as $item) {
            $realCakeId = $item['id'] ?? $item['cake_id'] ?? null;
            
            $cake = Cake::find($realCakeId);
            if ($cake) {
                $cake->decrement('stock', $item['quantity']);
            }
        }

        // 3. Securely create the order record
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name'    => $validated['name'],
            'customer_email'   => $validated['email'],
            'customer_phone'   => $validated['phone'],
            'delivery_address' => $validated['address'],
            'cart_items'       => json_encode($cart),
            'subtotal'         => $subtotal,
            'status' => 'pending',
        ]);

        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Order stored successfully in database!',
            'order_id' => $order->id
        ]);
    }

    public function index(){
        $orders = Order::latest()->paginate(10);

        return view('admin.dashboard', compact ('orders'));
    }
}