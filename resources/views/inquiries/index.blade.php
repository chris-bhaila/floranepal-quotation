@extends('layouts.app')

@section('title', 'My inquiries')

@section('content')
    <h1 class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">My inquiries</h1>
    <p class="mt-2 text-sm" style="color:var(--ink-soft);">
        Every quote request you've sent to a nursery, most recent first. This is a request only — nothing here has been ordered or charged.
    </p>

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
                            <h2 class="q-headline text-lg font-semibold" style="color:var(--moss);">{{ $inquiry->nursery->name }}</h2>
                            <p class="text-xs" style="color:var(--ink-soft);">Sent {{ $inquiry->created_at->format('M j, Y \a\t g:i A') }}</p>
                        </div>
                        <span class="q-chip px-3 py-1 text-xs capitalize">{{ $inquiry->status->value }}</span>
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
    @endif
@endsection
