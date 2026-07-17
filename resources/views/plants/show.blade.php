@extends('layouts.app')

@section('title', $plant->name)

@section('content')
    <a href="{{ route('nurseries.show', $plant->nursery) }}" class="inline-flex items-center gap-1 text-sm font-medium" style="color:var(--sage);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        {{ $plant->nursery->name }}
    </a>

    <div class="mt-4 grid gap-8 pb-8 lg:grid-cols-12">
        {{-- Gallery --}}
        <div class="lg:col-span-7">
            @include('partials.plant-photo', ['plant' => $plant, 'wrapClass' => 'aspect-[4/3] rounded-[1.5rem]', 'iconSize' => 64])

            <div class="mt-6">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($plant->category)
                        <span class="q-chip px-3 py-1.5 text-xs uppercase tracking-wide">{{ Str::headline($plant->category) }}</span>
                    @endif
                    @if ($plant->sunlight_requirement)
                        <span class="q-chip px-3 py-1.5 text-xs">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            {{ Str::headline($plant->sunlight_requirement) }}
                        </span>
                    @endif
                    @if ($plant->water_requirement)
                        <span class="q-chip px-3 py-1.5 text-xs">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 3s6 6.5 6 11a6 6 0 1 1-12 0c0-4.5 6-11 6-11Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                            {{ Str::headline($plant->water_requirement) }} water
                        </span>
                    @endif
                    @if ($plant->best_season)
                        <span class="q-chip px-3 py-1.5 text-xs">Best in {{ Str::headline($plant->best_season) }}</span>
                    @endif
                </div>

                @if ($plant->description)
                    <div class="mt-8 border-t pt-6" style="border-color:var(--line);">
                        <h3 class="q-headline text-lg font-semibold" style="color:var(--moss);">About this plant</h3>
                        <p class="mt-3 text-sm leading-relaxed" style="color:var(--ink-soft);">{{ $plant->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar — price + add to bag --}}
        <div class="lg:col-span-5">
            <div class="q-card sticky top-24 p-6 sm:p-7">
                <p class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--ink);">{{ $plant->name }}</p>
                @if ($plant->scientific_name)
                    <p class="mt-1 text-sm italic" style="color:var(--ink-soft);">{{ $plant->scientific_name }}</p>
                @endif

                <div class="mt-5 flex items-baseline gap-2">
                    <span class="q-headline text-2xl font-semibold" style="color:var(--moss-dark);">NPR {{ number_format($plant->effective_price, 2) }}</span>
                    @if ($plant->offer_price !== null && $plant->selling_price !== null)
                        <span class="text-sm line-through" style="color:var(--ink-soft);">{{ number_format($plant->selling_price, 2) }}</span>
                    @endif
                </div>

                <p class="mt-2 text-xs" style="color:var(--ink-soft);">
                    @if ($plant->stock_quantity > 0)
                        {{ $plant->stock_quantity }} in stock at {{ $plant->nursery->name }}
                    @else
                        Currently out of stock
                    @endif
                </p>

                <form method="POST" action="{{ route('bag.items.store') }}" class="mt-6"
                      data-bag-toast-form data-plant-name="{{ $plant->name }}">
                    @csrf
                    <input type="hidden" name="plant_id" value="{{ $plant->id }}">

                    <div class="flex items-center gap-3">
                        <div class="flex items-center rounded-lg" style="border:1px solid var(--line);">
                            <button type="button" onclick="fnAdjustQty(this,-1)" class="px-3 py-2.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Decrease quantity">−</button>
                            <input type="number" name="quantity" value="1" min="1"
                                   class="w-12 border-0 bg-transparent p-0 text-center text-sm focus:ring-0" style="color:var(--ink);">
                            <button type="button" onclick="fnAdjustQty(this,1)" class="px-3 py-2.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Increase quantity">+</button>
                        </div>

                        <button type="submit" class="q-btn-primary flex-1 rounded-full px-5 py-3 text-sm font-semibold"
                                @if ($plant->stock_quantity <= 0) disabled style="opacity:.5; cursor:not-allowed;" @endif>
                            Add to bag
                        </button>
                    </div>
                </form>

                @if ($plant->nursery->location)
                    <p class="mt-6 flex items-center gap-1.5 text-xs" style="color:var(--ink-soft);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-6.6 7-11.4A7 7 0 0 0 5 9.6C5 14.4 12 21 12 21Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9.5" r="2.2" stroke="currentColor" stroke-width="1.6"/></svg>
                        {{ $plant->nursery->location }}
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
