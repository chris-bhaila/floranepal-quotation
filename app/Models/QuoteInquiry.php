<?php

namespace App\Models;

use App\Enums\QuoteInquiryStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteInquiry extends Model
{
    protected $fillable = [
        'user_id',
        'nursery_id',
        'status',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'status' => QuoteInquiryStatus::class,
            'cancel_requested_at' => 'datetime',
            'contacted_at' => 'datetime',
            'canceled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function nursery(): BelongsTo
    {
        return $this->belongsTo(Nursery::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteInquiryItem::class);
    }
}
