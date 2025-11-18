<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index(Request $request)
{
// categories for navigation / browse
$categories = Category::orderBy('name', 'asc')->get();


// featured products (explicit flag)
$featuredProducts = Product::where('is_featured', true)
->where('stock', '>', 0)
->take(8)
->get();


// new arrivals
$newArrivals = Product::latest()->take(8)->get();


// low stock: below threshold (e.g., <=5)
$lowStockThreshold = 5;
$lowStockProducts = Product::where('stock', '<=', $lowStockThreshold)
->where('stock', '>', 0)
->take(6)
->get();


// bestsellers (by sales_count)
$bestsellers = Product::orderBy('sales_count', 'desc')
->where('stock', '>', 0)
->take(8)
->get();


return view('home.index', [
'categories' => $categories,
'featuredProducts' => $featuredProducts,
'newArrivals' => $newArrivals,
'lowStockProducts' => $lowStockProducts,
'bestsellers' => $bestsellers,
'lowStockThreshold' => $lowStockThreshold,
]);
}
}
