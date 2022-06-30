<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;

use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::defaultView('layouts.pagination.custom');
        view()->composer('layouts/shop', function ($view) {
            if (Auth::user()) {
              $cart = Cart::where('user_id', Auth::user()->id)->get();
              $view->with('cart', $cart);
            }
        });
    }
}
