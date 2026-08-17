<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cake;
use Illuminate\Http\Request;

class CakeController extends Controller
{
    // 1. PUBLIC SHOP PAGE (Customer view)
    public function index(Request $request)
    {
        $query = Cake::query();

        if ($search = $request->input('search')){
            $query->where(function ($q) use ($search){
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%");
            });
        };
        $cakes = $query->paginate(9)->withQueryString();
        // $cakes = Cake::latest()->paginate(9);
        return view('pages.shop', compact('cakes'));
    }

    // 2. ADMIN CATALOG TABLE PAGE
    public function adminIndex(Request $request)
    {
        $query =Cake::query();

        if($search = $request->input('search')){
            $query->where(function($q) use($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description','LIKE',"%{$search}%");
            });
        }
        $cakes = $query->latest()->paginate(15)->withQueryString();
        
        return view('admin.index', compact('cakes'));
    }

    // 3. SHOW CREATE FORM
    public function create()
    {
        return view('admin.create');
    }

    // 4. STORE NEW CAKE (Handles POST request from create form)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', strtolower($request->name))) . '.' . $image->getClientOriginalExtension();
            
            $image->move(public_path('images'), $imageName);
            $validated['image_path'] = 'images/' . $imageName;
        }

        Cake::create($validated);

        return redirect()->route('admin.cakes.index')->with('success', 'Cake created successfully!');
    }

    // 5. SHOW EDIT FORM
    public function edit($id)
    {
        $cake = Cake::findOrFail($id);
        return view('admin.edit', compact('cake'));
    }

    // 6. UPDATE EXISTING CAKE (Handles PUT request from edit form)
    public function update(Request $request, $id)
    {
        $cake = Cake::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle New Image Upload (and remove old one)
        if ($request->hasFile('image')) {
            if ($cake->image && file_exists(public_path($cake->image))) {
                unlink(public_path($cake->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', strtolower($request->name))) . '.' . $image->getClientOriginalExtension();
            
            $image->move(public_path('images'), $imageName);
            $validated['image_path'] = 'images/' . $imageName;
        }

        $cake->update($validated);

        return redirect()->route('admin.cakes.index')->with('success', 'Cake updated successfully!');
    }

    // 7. DELETE CAKE
    public function destroy($id)
    {
        $cake = Cake::findOrFail($id);

        // Delete image file if exists
        if ($cake->image && file_exists(public_path($cake->image))) {
            unlink(public_path($cake->image));
        }

        $cake->delete();

        return redirect()->route('admin.cakes.index')->with('success', 'Cake deleted successfully!');
    }

}