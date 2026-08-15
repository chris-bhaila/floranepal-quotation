<?php

namespace App\Console\Commands;

use App\Models\QuoteCart;
use App\Models\QuoteInquiry;
use Illuminate\Console\Command;

class PruneAbandonedQuoteCarts extends Command
{
    protected $signature = 'quote-carts:prune-abandoned';

    protected $description = 'Delete quote carts older than the configured threshold whose owner has never sent a quote inquiry';

    public function handle(): int
    {
        $days = config('quotes.cart_abandoned_after_days');

        $deleted = QuoteCart::query()
            ->where('created_at', '<', now()->subDays($days))
            ->whereNotIn('user_id', QuoteInquiry::select('user_id')->distinct())
            ->delete();

        $this->info("Pruned {$deleted} abandoned quote cart(s) older than {$days} days.");

        return self::SUCCESS;
    }
}
