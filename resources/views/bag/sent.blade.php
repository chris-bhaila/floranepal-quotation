{{--
    Confirmation page after "Send inquiry to seller". Shown once, right after
    BagController::send() splits the (now-cleared) cart into one
    QuoteInquiry per nursery — $inquiries is that fresh collection, with
    nursery + items.plant eager loaded.
--}}
@extends('layouts.app')

@section('title', 'Inquiry sent')

@section('content')
    <div class="mx-auto max-w-2xl text-center">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full" style="background:var(--moss-tint); color:var(--moss);">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>

        <h1 class="q-headline mt-4 text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">
            {{ $inquiries->count() === 1 ? 'Your inquiry has been sent' : 'Your inquiries have been sent' }}
        </h1>
        <p class="mx-auto mt-2 max-w-md text-sm" style="color:var(--ink-soft);">
            This is a request only — nothing has been ordered or charged. Each nursery below will follow up with you directly.
        </p>
    </div>

    <div class="mx-auto mt-10 flex max-w-2xl flex-col gap-6">
        @foreach ($inquiries as $inquiry)
            <section class="q-card p-5 sm:p-6">
                <div class="mb-4 flex items-center justify-between border-b pb-3" style="border-color:var(--line);">
                    <h2 class="q-headline text-lg font-semibold" style="color:var(--moss);">{{ $inquiry->nursery->name }}</h2>
                    <span class="q-chip px-3 py-1 text-xs capitalize">{{ $inquiry->status }}</span>
                </div>

                <ul class="flex flex-col gap-2.5">
                    @foreach ($inquiry->items as $item)
                        <li class="flex items-center justify-between gap-3 text-sm">
                            <span style="color:var(--ink);">{{ $item->quantity }} &times; {{ $item->plant->name }}</span>
                            <span style="color:var(--ink-soft);">NPR {{ number_format($item->price_at_send, 2) }} each</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>

    <div class="mx-auto mt-10 max-w-2xl text-center">
        <a href="{{ route('nurseries.index') }}" class="q-btn-primary inline-block rounded-full px-6 py-2.5 text-sm font-semibold">
            Browse more nurseries
        </a>
    </div>
@endsection
