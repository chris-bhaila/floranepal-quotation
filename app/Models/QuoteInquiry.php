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

    /**
     * The buyer may only REQUEST a cancellation (set cancel_requested_at); the
     * seller app owns every status change. Allowed while the quote is still
     * live and no request is already waiting — if the seller declines, the
     * field is cleared and this becomes true again.
     */
    public function canRequestCancellation(): bool
    {
        return in_array($this->status, [QuoteInquiryStatus::Pending, QuoteInquiryStatus::Contacted], true)
            && $this->cancel_requested_at === null;
    }

    public function hasOpenCancellationRequest(): bool
    {
        return $this->cancel_requested_at !== null && $this->status !== QuoteInquiryStatus::Canceled;
    }

    /** Sum of quantity × price_at_send — indicative only, prices are snapshots. */
    public function indicativeTotal(): float
    {
        return (float) $this->items->sum(fn ($item) => $item->quantity * (float) $item->price_at_send);
    }
}
