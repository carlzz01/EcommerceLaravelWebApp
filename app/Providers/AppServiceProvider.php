<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
{
    // Share wishlist count with all views
    View::composer('*', function ($view) {
        $wishlistCount = 0;

        if (Auth::check()) {
            $wishlistCount = Auth::user()->wishlist()->count();
        }

        $view->with('wishlistCount', $wishlistCount);
    });
}


    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    
}
