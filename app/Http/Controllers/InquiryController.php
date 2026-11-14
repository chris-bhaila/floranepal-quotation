<?php

namespace App\Http\Controllers;

use App\Enums\QuoteInquiryStatus;
use App\Models\QuoteInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = $request->user()
            ->quoteInquiries()
            ->with('nursery', 'items.plant')
            ->latest()
            ->get();

        return view('inquiries.index', ['inquiries' => $inquiries]);
    }

    /**
     * Customer asks the nursery to cancel. Sets cancel_requested_at and
     * nothing else — status changes belong to the seller app.
     */
    public function requestCancellation(Request $request, int $inquiry): RedirectResponse
    {
        // Ownership: user_id holds the logged-in customer's id; anyone else's inquiry is a 404.
        $owned = QuoteInquiry::where('user_id', $request->user()->id)->findOrFail($inquiry);

        $result = DB::transaction(function () use ($owned) {
            $locked = QuoteInquiry::whereKey($owned->id)->lockForUpdate()->firstOrFail();

            if ($locked->cancel_requested_at !== null && $locked->status !== QuoteInquiryStatus::Canceled) {
                return ['error', 'You\'ve already asked this nursery to cancel. They\'ll get back to you.'];
            }
            if (! $locked->canRequestCancellation()) {
                return ['error', 'This quote can no longer be canceled.'];
            }

            $locked->cancel_requested_at = now();
            $locked->save();

            return ['status', 'Cancellation requested. The nursery will review it.'];
        });

        return redirect()->route('inquiries.index')->with($result[0], $result[1]);
    }
}
