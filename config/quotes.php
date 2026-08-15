<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Abandoned Cart Threshold
    |--------------------------------------------------------------------------
    |
    | Carts older than this many days, belonging to customers who have never
    | sent a quote inquiry, are deleted by the quote-carts:prune-abandoned
    | scheduled command (see routes/console.php).
    |
    */

    'cart_abandoned_after_days' => env('QUOTE_CART_ABANDONED_AFTER_DAYS', 30),

];
