<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteCart extends Model
{
    protected $fillable = ['user_id'];

    public function items(): HasMany
    {
        return $this->hasMany(QuoteCartItem::class);
    }

    public function total(): float
    {
        return $this->items->sum(fn (QuoteCartItem $item) => $item->quantity * $item->plant->effective_price);
    }
}
