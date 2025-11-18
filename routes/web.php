<?php

use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ThankYouController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\NewArrivalsController;


// --- Public/Frontend Routes ---

// Home Page: redirect guests to login, authenticated users to dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Public Shop Routes
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [ProductController::class, 'shopShow'])->name('shop.show');

// About Us Page
Route::get('/about-us', [AboutUsController::class, 'index'])->name('aboutus.index');

// New Arrivals Route
Route::get('/new-arrivals', [NewArrivalsController::class, 'index'])->name('newarrivals.index');

// Contact Page Route
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Static informational pages referenced in footer
Route::get('/careers', function () { return view('pages.careers'); })->name('careers.index');
Route::get('/privacy-policy', function () { return view('pages.privacy'); })->name('privacy.index');
Route::get('/terms-of-service', function () { return view('pages.terms'); })->name('terms.index');
Route::get('/faqs', function () { return view('pages.faqs'); })->name('faqs.index');
Route::get('/returns', function () { return view('pages.returns'); })->name('returns.index');

// Subscription route (newsletter)
Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe');


// --- Cart Routes (Using Darryldecode Cart ID/Item Key as parameter) ---

// KOREKSYON: Pinalitan ang 'cart.store' ng 'cart.add' at idinagdag ang '{product}' parameter para tumugma sa Blade view.
Route::post('/cart/add/{product}', [CartController::class, 'store'])->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

// FIX: Pinalitan ang parameter mula '{product}' (na ginamit sa Wishlist) patungong '{id}' (para sa Cart Item ID)
// Ang Controller method ay 'destroy' pero ang route name ay 'cart.remove' para tumugma sa Blade.
Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])->name('cart.remove'); 
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');


// Checkout Routes (Protected - user must be logged in)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/thank-you', [ThankYouController::class, 'index'])->name('thankyou.index');
});


// --- Authenticated & Admin Routes ---

// Dashboard Route (User lands here after login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // Wishlist Routes
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

    // Admin-prefixed routes (requires auth + admin)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        // Admin Dashboard
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Admin resource CRUD
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        // Admin wishlist overview
        Route::get('wishlists', [\App\Http\Controllers\Admin\WishlistController::class, 'index'])->name('wishlists.index');
        Route::delete('wishlists/{id}', [\App\Http\Controllers\Admin\WishlistController::class, 'destroy'])->name('wishlists.destroy');
    });

    // Admin: Add/Remove product from New Arrivals (featured)
    Route::post('/new-arrivals/add/{product}', [NewArrivalsController::class, 'add'])->name('newarrivals.add');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';