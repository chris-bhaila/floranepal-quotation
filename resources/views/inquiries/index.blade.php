@extends('layouts.app')

@section('title', 'My inquiries')

@php
    use App\Enums\QuoteInquiryStatus;
    // Same hues as the seller app: pending orange, contacted green, canceled red.
    $badge = [
        QuoteInquiryStatus::Pending->value => 'background:#FFEDD5; color:#C2410C;',
        QuoteInquiryStatus::Contacted->value => 'background:#DCFCE7; color:#15803D;',
        QuoteInquiryStatus::Canceled->value => 'background:#FEE2E2; color:#B91C1C;',
    ];
@endphp

@section('content')
    <h1 class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">My inquiries</h1>
    <p class="mt-2 text-sm" style="color:var(--ink-soft);">
        Every quote request you've sent to a nursery, most recent first. This is a request only — nothing here has been ordered or charged.
    </p>

    @if (session('status'))
        <div class="mx-auto mt-6 max-w-2xl rounded-2xl px-4 py-3 text-sm font-semibold" style="background:var(--moss-tint); color:var(--moss-dark);" role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="mx-auto mt-6 max-w-2xl rounded-2xl px-4 py-3 text-sm font-semibold" style="background:#FEE2E2; color:#B91C1C;" role="alert">{{ session('error') }}</div>
    @endif

    @if ($inquiries->isEmpty())
        <div class="q-card mt-8 p-8 text-center">
            <p class="text-sm" style="color:var(--ink-soft);">You haven't sent any inquiries yet.</p>
            <a href="{{ route('nurseries.index') }}" class="q-btn-primary mt-4 inline-block rounded-full px-6 py-2.5 text-sm font-semibold">
                Browse nurseries
            </a>
        </div>
    @else
        <div class="mx-auto mt-8 flex max-w-2xl flex-col gap-6">
            @foreach ($inquiries as $inquiry)
                <section class="q-card fn-rise p-5 sm:p-6" style="animation-delay: {{ min($loop->index * 60, 600) }}ms">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b pb-3" style="border-color:var(--line);">
                        <div>
                            <h2 class="q-headline text-lg font-semibold" style="color:var(--moss);">{{ $inquiry->nursery?->name ?? 'Nursery no longer listed' }}</h2>
                            <p class="text-xs" style="color:var(--ink-soft);">Sent {{ $inquiry->created_at->format('M j, Y \a\t g:i A') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold capitalize" style="{{ $badge[$inquiry->status->value] }}">{{ $inquiry->status->value }}</span>
                    </div>

                    <ul class="flex flex-col gap-2.5">
                        @foreach ($inquiry->items as $item)
                            <li class="flex items-center justify-between gap-3 text-sm">
                                <span style="color:var(--ink);">{{ $item->quantity }} &times; {{ $item->plant_name }}</span>
                                <span class="whitespace-nowrap" style="color:var(--ink-soft);">
                                    NPR {{ number_format($item->price_at_send, 2) }} each
                                    &middot; NPR {{ number_format($item->quantity * $item->price_at_send, 2) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 flex items-center justify-between border-t pt-3 text-sm font-semibold" style="border-color:var(--line); color:var(--ink);">
                        <span>Indicative total</span>
                        <span>NPR {{ number_format($inquiry->indicativeTotal(), 2) }}</span>
                    </div>

                    @if ($inquiry->hasOpenCancellationRequest())
                        <p class="mt-4 text-sm font-semibold" style="color:var(--moss-dark);">
                            Cancellation requested, waiting for the nursery
                        </p>
                    @endif

                    @if ($inquiry->canRequestCancellation())
                        <button type="button" data-cancel-trigger data-cancel-action="{{ route('inquiries.cancellation.store', $inquiry->id) }}"
                                class="q-btn-danger mt-4 cursor-pointer rounded-full px-5 py-2 text-sm font-semibold">
                            Request cancellation
                        </button>
                    @endif
                </section>
            @endforeach
        </div>
    @endif

    @if ($inquiries->contains(fn ($i) => $i->canRequestCancellation()))
    {{-- Confirm step — same overlay pattern as the bag modal. Shared by every card; the form action is set when a card's button is clicked. --}}
    <div id="cancel-modal" class="fixed inset-0 z-40 hidden" aria-hidden="true">
        <div id="cancel-modal-backdrop" class="absolute inset-0" style="background:rgba(1,45,29,0.45);"></div>
        <div class="absolute inset-0 flex items-center justify-center p-6">
            <div class="relative w-full max-w-sm rounded-[1.5rem] p-6" style="background:var(--paper);"
                 role="dialog" aria-modal="true" aria-labelledby="cancel-modal-title">
                <h2 id="cancel-modal-title" class="q-headline text-lg font-semibold" style="color:var(--moss);">Request cancellation?</h2>
                <p class="mt-2 text-sm" style="color:var(--ink-soft);">
                    We'll ask the nursery to cancel this quote. They decide — you'll see the result here.
                </p>
                <div class="mt-5 flex gap-3">
                    <button type="button" id="cancel-modal-close" class="q-btn-outline flex-1 cursor-pointer rounded-full px-4 py-2.5 text-sm font-semibold">Keep quote</button>
                    <form id="cancel-modal-form" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="q-btn-danger w-full cursor-pointer rounded-full px-4 py-2.5 text-sm font-semibold">Yes, request it</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('cancel-modal');
            const form = document.getElementById('cancel-modal-form');
            const close = () => { modal.classList.add('hidden'); modal.setAttribute('aria-hidden', 'true'); };

            document.addEventListener('click', function (event) {
                const trigger = event.target.closest('[data-cancel-trigger]');
                if (trigger) {
                    form.action = trigger.dataset.cancelAction;
                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                    return;
                }
                if (event.target.closest('#cancel-modal-close') || event.target.id === 'cancel-modal-backdrop') close();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') close();
            });
        })();
    </script>
    @endif
@endsection
