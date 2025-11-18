<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        // Insert if not exists
        DB::table('subscriptions')->updateOrInsert(
            ['email' => $request->email],
            ['updated_at' => now(), 'created_at' => now()]
        );

        return redirect()->back()->with('success', 'Thank you for subscribing');
    }
}
