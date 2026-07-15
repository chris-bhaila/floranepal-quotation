<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteCartItem extends Model
{
    protected $fillable = ['quote_cart_id', 'plant_id', 'quantity'];

    public function cart(): BelongsTo
    {
        return $this->belongsTo(QuoteCart::class, 'quote_cart_id');
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }
}
