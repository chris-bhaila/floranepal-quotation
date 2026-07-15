<?php

namespace App\Providers;

use App\Models\QuoteCart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
    public function boot(): void
    {
        // Shared on every view so the header bag badge, mobile sticky bar,
        // and bag modal trigger all reflect the visitor's cart without each
        // controller having to remember to pass it in.
        View::composer('*', function ($view): void {
            $cart = request()->attributes->get('quoteCart');

            if (! $cart instanceof QuoteCart) {
                return;
            }

            $cart->loadMissing('items.plant');

            $view->with('globalCartCount', $cart->items->sum('quantity'));
            $view->with('globalCartTotal', $cart->total());
        });
    }
}
