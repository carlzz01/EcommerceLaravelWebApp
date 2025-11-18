<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Redirect;

class NewArrivalsController extends Controller
{
    /**
     * Display the New Arrivals page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = Product::where('is_featured', true)->latest()->paginate(12);
        return view('newarrivals.index', compact('products'));
    }

    /**
     * Toggle a product as new arrival (is_featured)
     *
     * @param  mixed  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add($product)
    {
        $p = Product::findOrFail($product);
        $p->is_featured = ! (bool) $p->is_featured;
        $p->save();

        $message = $p->is_featured ? 'Product added to New Arrivals.' : 'Product removed from New Arrivals.';
        return Redirect::back()->with('success', $message);
    }
}