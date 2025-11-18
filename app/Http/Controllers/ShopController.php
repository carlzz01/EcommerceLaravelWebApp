<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ShopController;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display the shop page with products, search, and pagination.
     */
  

public function index(Request $request)
{
    $query = Product::query();

    // Search
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Filter by category
    if ($request->has('category') && $request->category != '') {
        $query->where('category_id', $request->category);
    }

    // Filter by price range
    $maxPrice = $request->input('max_price', 1000); // Default max price
    if ($request->has('max_price') && $request->max_price != '') {
        $query->where('price', '<=', $maxPrice);
    }

    $products = $query->paginate(25);

    // Pass categories for filter dropdown and max price
    $categories = Category::all();
    $currentMaxPrice = $maxPrice;

    return view('shop.index', compact('products', 'categories', 'currentMaxPrice'));
}

    /**
     * Display a single product detail page.
     */
    public function show(Product $product)
    {
        return view('shop.show', compact('product'));
    }
}
