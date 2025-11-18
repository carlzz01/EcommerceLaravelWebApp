<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartController extends Controller
{
    // Show the cart page
    public function index()
    {
        // Cart::getContent() can be used directly in Blade
        return view('cart.index');
    }

    // Add product to cart
    public function store(Request $request, $product)
    {
        $product = Product::findOrFail($product);
        $quantity = $request->quantity ?? 1;

        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        Cart::add([
            'id'       => $product->id,
            'name'     => $product->name,
            'price'    => $product->price,
            'quantity' => $quantity,
            'attributes' => [
                'image'       => $product->image ?? 'default.jpg',
                'stock'       => $product->stock,
                'sales_count' => $product->sales_count ?? 0,
            ],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Product added to cart!',
                'cartCount' => Cart::getContent()->count(),
                'cartTotal' => number_format(Cart::getTotal(), 2),
            ]);
        }

        return redirect()->route('shop.index')->with('success', 'Product added to cart!');
    }

    // Remove a single item
    public function destroy(Request $request, $id)
    {
        Cart::remove($id);

        if ($request->ajax()) {
            return response()->json([
                'cartSubtotal' => number_format(Cart::getTotal(), 2),
                'cartTax'      => number_format(Cart::getTotal() * 0.10, 2),
                'cartTotal'    => number_format(Cart::getTotal() * 1.10, 2),
                'cartCount'    => Cart::getContent()->count(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product removed from cart.');
    }

    // Clear entire cart
    public function clear(Request $request)
    {
        Cart::clear();

        if ($request->ajax()) {
            return response()->json([
                'cartSubtotal' => '0.00',
                'cartTax'      => '0.00',
                'cartTotal'    => '0.00',
                'cartCount'    => 0,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    // Update quantity
    public function update(Request $request, $id)
    {
        $quantity = max(1, (int) $request->quantity); // Ensure minimum 1

        // Check if item exists
        $item = Cart::get($id);
        if (!$item) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        // Check stock limit
        if (isset($item->attributes->stock) && $quantity > $item->attributes->stock) {
            return response()->json([
                'error'        => 'Quantity exceeds stock limit',
                'itemSubtotal' => number_format($item->getPriceSum(), 2),
                'cartSubtotal' => number_format(Cart::getTotal(), 2),
                'cartTax'      => number_format(Cart::getTotal() * 0.10, 2),
                'cartTotal'    => number_format(Cart::getTotal() * 1.10, 2),
                'cartCount'    => Cart::getContent()->count(),
            ]);
        }

        // Update cart quantity
        Cart::update($id, [
            'quantity' => [
                'relative' => false,
                'value'    => $quantity,
            ]
        ]);

        $item = Cart::get($id);

        if ($request->ajax()) {
            return response()->json([
                'itemSubtotal' => number_format($item->getPriceSum(), 2),
                'cartSubtotal' => number_format(Cart::getTotal(), 2),
                'cartTax'      => number_format(Cart::getTotal() * 0.10, 2),
                'cartTotal'    => number_format(Cart::getTotal() * 1.10, 2),
                'cartCount'    => Cart::getContent()->count(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }
}
