<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class ThankYouController extends Controller
{
    public function index()
    {
        // Get the user's latest order (most recent)
        $order = Auth::user()->orders()
            ->latest()
            ->first();

        if (!$order) {
            return redirect()->route('shop.index')
                ->with('error', 'No order found. Please place an order first.');
        }

        return view('thankyou.index', compact('order'));
    }
}
