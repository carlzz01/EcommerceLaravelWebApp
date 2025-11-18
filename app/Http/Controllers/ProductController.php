<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function shopShow($id)
{
    // Use Eloquent to fetch product by ID
    $product = Product::findOrFail($id);  // now $product is a model with ->id, ->sku, ->name etc.
    
    return view('products.show', compact('product'));
}


    public function shop()
    {
        // Load products with category, 12 per page
        $products = Product::with('category')->latest()->paginate(12);

        // Return shop view
        return view('shop.index', compact('products'));
    }

    /**
     * Display a listing of the resource.
     */
   public function index()
{
    // Get all products with their category, paginated (6 per page)
    $products = Product::with('category')->latest()->paginate(6);

    // Pass $products to the view
    return view('products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. I-validate ang lahat ng fields (ang validated data ay nasa $data na)
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
        ]);
        
       

        // 2. Handle image upload: save to storage/app/public/products
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            // 🔴 FIX #2: DINAGDAG ang linyang ito. Kailangan mong ilagay ang $path sa $data array!
            $data['image'] = $path; 
        }

        Product::create($data); // Ginagamit ang $data na may image path

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return redirect()->route('admin.products.index')
                             ->with('error', 'Product not found.');
        }

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::find($id);

        if (! $product) {
            return redirect()->route('admin.products.index')
                             ->with('error', 'Product not found.');
        }

        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // 1. I-validate ang lahat ng fields
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id', 
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        // 🔴 FIX #3: TINANGGAL ang $data = $request->only(...)

        // 2. Handle image update
        if ($request->hasFile('image')) {
            // A. Delete old image if it exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // B. Store the new image
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path; 
        } else {
            // 🔴 FIX #4: Kapag walang bagong image, panatilihin ang lumang path.
            $data['image'] = $product->image;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete image before deleting the product record
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product deleted successfully.');
    }
}