@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero — staggered rise-in on page load, so the landing page greets
         visitors with motion instead of snapping fully-formed onto screen. --}}
    <div class="flex flex-col items-center px-2 pb-14 pt-6 text-center sm:pb-20">
        <img src="{{ asset('images/floranepal_logo_with_tagline_tp.png') }}"
             alt="FloraNepal — Botanical Marketplace"
             class="fn-rise h-auto w-full max-w-[320px] sm:max-w-[380px]">

        <h1 class="fn-rise q-headline mt-8 max-w-2xl text-3xl font-semibold sm:text-5xl" style="color:var(--moss); animation-delay: 90ms;">
            Real plants, real nurseries, one simple quote.
        </h1>
        <p class="fn-rise mx-auto mt-4 max-w-lg text-sm sm:text-base" style="color:var(--ink-soft); animation-delay: 180ms;">
            Browse live inventory from nurseries across Nepal, add what catches your eye to a bag, and walk away with a quote — no account, no commitment.
        </p>

        <div class="fn-rise mt-8 flex flex-wrap items-center justify-center gap-3" style="animation-delay: 270ms;">
            <a href="{{ route('nurseries.index') }}" class="q-btn-primary rounded-full px-7 py-3 text-sm font-semibold">
                Browse nurseries
            </a>
            <a href="{{ route('bag.index') }}"
               data-bag-modal-trigger
               class="q-btn-outline rounded-full px-7 py-3 text-sm font-semibold">
                View your bag
            </a>
        </div>
    </div>

    {{-- How it works --}}
    <div class="grid gap-6 border-y py-10 sm:grid-cols-3 sm:gap-8" style="border-color:var(--line);">
        <div class="fn-rise text-center sm:text-left" style="animation-delay: 90ms;">
            <span class="q-chip inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold">1</span>
            <h3 class="q-headline mt-3 text-lg font-semibold" style="color:var(--moss);">Browse nurseries</h3>
            <p class="mt-1.5 text-sm" style="color:var(--ink-soft);">Explore plants listed by local nurseries, with real prices and availability.</p>
        </div>
        <div class="fn-rise text-center sm:text-left" style="animation-delay: 180ms;">
            <span class="q-chip inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold">2</span>
            <h3 class="q-headline mt-3 text-lg font-semibold" style="color:var(--moss);">Add to your bag</h3>
            <p class="mt-1.5 text-sm" style="color:var(--ink-soft);">Pick quantities across as many nurseries as you like — it all lives in one bag.</p>
        </div>
        <div class="fn-rise text-center sm:text-left" style="animation-delay: 270ms;">
            <span class="q-chip inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold">3</span>
            <h3 class="q-headline mt-3 text-lg font-semibold" style="color:var(--moss);">Get your quote</h3>
            <p class="mt-1.5 text-sm" style="color:var(--ink-soft);">See an instant estimated total. Nothing is ordered or charged — it's just a quote.</p>
        </div>
    </div>

    {{-- Featured nurseries --}}
    @if ($featuredNurseries->isNotEmpty())
        <section class="py-12 sm:py-16">
            <div class="fn-rise mb-6 flex items-end justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--sage);">Featured</p>
                    <h2 class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">Popular nurseries</h2>
                </div>
                <a href="{{ route('nurseries.index') }}"
                   class="q-btn-outline shrink-0 rounded-full px-5 py-2 text-sm font-semibold">
                    View all →
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($featuredNurseries as $nursery)
                    <a href="{{ route('nurseries.show', $nursery) }}"
                       class="q-card fn-rise block overflow-hidden"
                       style="animation-delay: {{ min($loop->index * 60, 600) }}ms">
                        <div class="flex items-center gap-3 px-5 py-5" style="background:var(--moss-tint);">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full shadow-sm" style="background:var(--surface); color:var(--moss);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <h3 class="q-headline min-w-0 text-lg font-semibold leading-snug" style="color:var(--moss);">{{ $nursery->name }}</h3>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-5 py-4">
                            <div class="min-w-0">
                                @if ($nursery->location)
                                    <p class="truncate text-sm" style="color:var(--ink-soft);">{{ $nursery->location }}</p>
                                @endif
                                <span class="q-chip mt-1.5 px-2.5 py-0.5 text-xs">
                                    {{ $nursery->plants_count }} {{ Str::plural('plant', $nursery->plants_count) }}
                                </span>
                            </div>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0" style="color:var(--ink-soft);">
                                <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Trending plants --}}
    @if ($trendingPlants->isNotEmpty())
        <section class="py-12 sm:py-16">
            <div class="fn-rise mb-6">
                <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--sage);">Fresh listings</p>
                <h2 class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">Newest plants</h2>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @foreach ($trendingPlants as $plant)
                    <div class="q-card fn-rise flex flex-col overflow-hidden" style="animation-delay: {{ min($loop->index * 60, 600) }}ms">
                        <a href="{{ route('plants.show', $plant) }}" class="block">
                            @include('partials.plant-photo', ['plant' => $plant, 'wrapClass' => 'aspect-[4/3]', 'iconSize' => 44])
                        </a>
                        <div class="flex flex-1 flex-col p-4">
                            @if ($plant->category)
                                <span class="q-chip w-fit px-2 py-0.5 text-[11px] uppercase tracking-wide">{{ Str::headline($plant->category) }}</span>
                            @endif
                            <a href="{{ route('plants.show', $plant) }}" class="mt-2 block">
                                <h3 class="font-semibold leading-snug hover:underline" style="color:var(--ink);">{{ $plant->name }}</h3>
                                <p class="text-sm" style="color:var(--ink-soft);">{{ $plant->nursery->name }}</p>
                            </a>
                            <p class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-lg font-bold" style="color:var(--moss-dark);">NPR {{ number_format($plant->effective_price, 2) }}</span>
                                @if ($plant->offer_price !== null && $plant->selling_price !== null)
                                    <span class="text-xs font-normal line-through" style="color:var(--ink-soft);">{{ number_format($plant->selling_price, 2) }}</span>
                                @endif
                            </p>

                            <form method="POST" action="{{ route('bag.items.store') }}" class="mt-3 flex items-center gap-2 pt-1"
                                  data-bag-toast-form data-plant-name="{{ $plant->name }}">
                                @csrf
                                <input type="hidden" name="plant_id" value="{{ $plant->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="q-btn-primary flex-1 rounded-lg px-3 py-2 text-sm font-semibold">
                                    Add to bag
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Closing CTA --}}
    <section class="fn-rise my-4 overflow-hidden rounded-[1.75rem] px-8 py-14 text-center sm:my-8 sm:px-16"
              style="background:linear-gradient(135deg, var(--moss) 0%, var(--moss-dark) 100%);">
        <h2 class="q-headline mx-auto max-w-xl text-2xl font-semibold text-white sm:text-3xl">
            Ready to find your next plant?
        </h2>
        <p class="mx-auto mt-3 max-w-md text-sm text-white/80">
            Start browsing nurseries near you and build your quote today.
        </p>
        <a href="{{ route('nurseries.index') }}"
           class="q-btn-onmoss mt-7 inline-block rounded-full px-8 py-3 text-sm font-semibold">
            Browse nurseries
        </a>
    </section>
@endsection
