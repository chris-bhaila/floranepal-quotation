<?php

namespace App\Http\Middleware;

use App\Models\QuoteCart;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the signed-in user's quote cart. Guest requests (the OAuth flow,
 * dev-login) have no cart to resolve and simply pass through — every route
 * that actually needs a cart is behind the `auth` middleware.
 */
class ResolveQuoteCart
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $cart = QuoteCart::firstOrCreate(['user_id' => Auth::id()]);
            $request->attributes->set('quoteCart', $cart);
        }

        return $next($request);
    }
}
