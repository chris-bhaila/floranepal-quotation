<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Read-only mapping onto FloraNepal's existing `plants` table.
 * This app has no migration for this table and must never write to it.
 */
class Plant extends Model
{
    protected $table = 'plants';

    protected $guarded = ['*'];

    public function nursery(): BelongsTo
    {
        return $this->belongsTo(Nursery::class);
    }

    /**
     * Offer price wins when set, otherwise fall back to selling price.
     */
    protected function effectivePrice(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->offer_price ?? $this->selling_price,
        );
    }
}
