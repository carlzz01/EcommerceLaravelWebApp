<?php

namespace App\Http\Controllers;

use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'name' => 'required|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
            'payment_method_input' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            // 2. Check stock for every item in cart
            foreach (Cart::getContent() as $item) {
                $product = Product::findOrFail($item->id);
                if ($product->stock < $item->quantity) {
                    DB::rollBack();
                    return redirect()->route('cart.index')
                        ->with('error', 'The product "' . $product->name . '" does not have enough stock.');
                }
            }

            // 3. Calculate totals
            $subtotal = Cart::getTotal();
            $shipping = 5.00; // or calculate dynamically
            $taxRate = 0.08;
            $tax = $subtotal * $taxRate;
            $total = $subtotal + $shipping + $tax;

            // 4. Create the Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $total,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address_line_1' => $request->address_line_1,
                'city' => $request->city,
                'payment_method' => $request->payment_method_input,
            ]);

            // 5. Create the Order Items (pivot table) and update stock
            foreach (Cart::getContent() as $item) {
                $order->products()->attach($item->id, [
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);

                $product = Product::findOrFail($item->id);
                $product->stock -= $item->quantity;
                $product->save();
            }

            // 6. Commit the transaction
            DB::commit();

            // 7. Clear the cart
            Cart::clear();

            // 8. Redirect to thank you page
            return redirect()->route('thankyou.index')
                ->with('success', 'Order placed successfully! Thank you for your purchase.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('checkout.index')
                ->with('error', 'An error occurred while placing your order. Please try again. Error: ' . $e->getMessage());
        }
    }

    public function index()
    {
        // If cart is empty, redirect back to shop
        if (Cart::getContent()->count() == 0) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        // Pass the cart total to the view
        $cartTotal = Cart::getTotal();
        return view('checkout.index', compact('cartTotal'));
    }
}
