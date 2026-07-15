<?php

namespace App\Http\Middleware;

use App\Models\QuoteCart;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the visitor's quote cart from a long-lived cookie instead of a
 * session or account. There is deliberately no login: this means clearing
 * cookies or switching browsers/devices loses the cart, since nothing ties
 * it to a person. That's an accepted tradeoff, not a bug — the tool is meant
 * to be used anonymously with zero signup friction.
 */
class ResolveQuoteCart
{
    private const COOKIE_NAME = 'quote_cart_token';

    private const COOKIE_MINUTES = 60 * 24 * 365 * 2; // ~2 years

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie(self::COOKIE_NAME);

        $cart = $token ? QuoteCart::where('token', $token)->first() : null;

        if (! $cart) {
            $token = (string) Str::uuid();
            $cart = QuoteCart::create(['token' => $token]);
        }

        $request->attributes->set('quoteCart', $cart);

        $response = $next($request);

        Cookie::queue(self::COOKIE_NAME, $token, self::COOKIE_MINUTES);

        return $response;
    }
}
