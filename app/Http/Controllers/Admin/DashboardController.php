<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cake;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Calculate overall stats
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('subtotal');
        $totalCakes = Cake::count();  
        
        // 2. Fetch cakes with stock lower than 5 items
        $lowStockCakes = Cake::where('stock', '<=', 5)->get();

        // 3. Fetch recent 5 orders
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalOrders', 
            'totalRevenue', 
            'totalCakes', 
            'lowStockCakes', 
            'recentOrders'
        ));
    }

    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);

        $cake = Cake::findOrFail($id);
        $cake->update(['stock' => $request->stock]);

        return back()->with('success', "Stock for {$cake->name} updated successfully!");
    }
}
