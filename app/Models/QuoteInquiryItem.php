<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteInquiryItem extends Model
{
    protected $fillable = ['quote_inquiry_id', 'plant_id', 'plant_name', 'quantity', 'price_at_send'];

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(QuoteInquiry::class, 'quote_inquiry_id');
    }

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }
}
