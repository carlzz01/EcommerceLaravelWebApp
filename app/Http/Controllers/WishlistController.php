<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
     public function update(Request $request, Product $product)
    {
        // 1. I-validate ang lahat ng fields
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id', 
            
        ]);
    }

    public function index()
    {
        $user = auth()->user();

        $products = $user->wishlist()->with('category')->paginate(12);

        return view('wishlist.index', compact('products'));
    }
    
    /**
     * Toggle a product in the user's wishlist
     */
    public function toggle(Product $product, Request $request)
    {
        // 1. Check for authenticated user
        $user = Auth::user();

        if (!$user) {
            // Instead of JSON, redirect back with a warning message if not logged in
            return back()->with('warning', 'Please login to add items to your wishlist.');
        }

        // 2. Toggle wishlist logic
        $exists = $user->wishlist()->where('product_id', $product->id)->exists();
        $productName = $product->name;
        $message = '';
        $icon = '';

        if ($exists) {
            $user->wishlist()->detach($product->id);
            $message = "Removed **{$productName}** from your Wishlist.";
            $icon = 'heart-off'; // For custom icon later if needed
        } else {
            $user->wishlist()->attach($product->id);
            $message = "Added **{$productName}** to your Wishlist!";
            $icon = 'heart'; // For custom icon later if needed
        }

        // 3. Return a standard redirect with a success flash message.
        // This makes the page refresh and the JS (from the previous answer) detect the 'success' message.
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => $message,
                'action' => $exists ? 'removed' : 'added',
                'wishlistCount' => $user->wishlist()->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}