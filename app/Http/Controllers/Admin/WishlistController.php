<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    /**
     * Display a listing of wishlist entries with user and product info.
     */
    public function index(Request $request)
    {
        $query = DB::table('wishlists')
            ->join('users', 'wishlist   s.user_id', '=', 'users.id')
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->select(
                'wishlists.id as wishlist_id',
                'users.id as user_id',
                'users.name as user_name',
                'users.email as user_email',
                'products.id as product_id',
                'products.name as product_name',
                'products.sku as product_sku',
                'wishlists.created_at',
                'wishlists.updated_at'
            )
            ->orderBy('wishlists.created_at', 'desc');

        $wishlists = $query->paginate(25);

        return view('admin.wishlists.index', compact('wishlists'));
    }

    /**
     * Remove the specified wishlist entry.
     */
    public function destroy($id)
    {
        DB::table('wishlists')->where('id', $id)->delete();

        return redirect()->route('admin.wishlists.index')->with('success', 'Wishlist entry deleted.');
    }
}
