<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cake; 

class CartController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'cake_id'  => 'required|integer|exists:cakes,id',
            'size'     => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        // 2. Fetch the cake from the database to make sure it exists
        $cake = Cake::findOrFail($validated['cake_id']);

        // 3. Get the existing cart from the session (default to an empty array if empty)
        $cart = session()->get('cart', []);

        // 4. Create a unique identifier for this item based on ID and Size
        // This ensures "Medium Chocolate" and "Large Chocolate" don't merge into one line item!
        $cartKey = $cake->id . '_' . $validated['size'];

        // 5. Add or update the item in the cart array
        if (isset($cart[$cartKey])) {
            // If the exact cake and size are already in the cart, just increase the quantity
            $cart[$cartKey]['quantity'] += $validated['quantity'];
        } else {
            // Otherwise, add it as a new item
            $cart[$cartKey] = [
                'cake_id'    => $cake->id,
                'name'       => $cake->name,
                'price'      => $cake->price,
                'size'       => $validated['size'],
                'quantity'   => $validated['quantity'],
                'image_path' => $cake->image_path ?? $cake->image ?? 'images/header-logo.png',
            ];
        }

        // 6. Save our updated cart array back into the session
        session()->put('cart', $cart);

        // 7. Go back to the shop page with a friendly success banner!
        return redirect()->back()->with('success', $cake->name . ' (' . $validated['size'] . ') added to cart!');
    }

    // Add this inside your CartController class:
    public function index()
    {
        // Retrieve the cart from the session, default to an empty array if empty
        $cart = session()->get('cart', []);

        // return view('pages.cart', compact('cart'));
        return view('pages.cart', ['cart' =>$cart]);
    }

    public function remove(Request $request)
    {
        // Check if the item ID was sent in the request
        if ($request->id) {
            $cart = session()->get('cart');

            // If the item exists in our cart session, remove it
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }

            return redirect()->back()->with('success', 'Cake removed from your basket!');
        }
    }
}