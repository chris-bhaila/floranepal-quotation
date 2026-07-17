@extends('layouts.app')

@section('title', $nursery->name)

@section('content')
    <a href="{{ route('nurseries.index') }}" class="inline-flex items-center gap-1 text-sm font-medium" style="color:var(--sage);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        All nurseries
    </a>

    {{-- Hero panel — no uploaded nursery photography, so we lean on a tinted
         gradient panel with the nursery's initial, echoing the Stitch "Nursery
         Profile" hero without fabricating imagery that doesn't exist. --}}
    <div class="mt-4 overflow-hidden rounded-[1.75rem]" style="background:linear-gradient(135deg, var(--moss) 0%, var(--moss-dark) 100%);">
        <div class="flex flex-col gap-6 p-8 sm:p-10 md:flex-row md:items-end md:justify-between">
            <div class="flex items-center gap-5">
                <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full text-2xl font-semibold" style="background:rgba(255,255,255,0.15); color:#fff;">
                    {{ Str::substr($nursery->name, 0, 1) }}
                </span>
                <div>
                    <h1 class="q-headline text-3xl font-semibold text-white sm:text-4xl">{{ $nursery->name }}</h1>
                    @if ($nursery->location)
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-white/80">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-6.6 7-11.4A7 7 0 0 0 5 9.6C5 14.4 12 21 12 21Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9.5" r="2.2" stroke="currentColor" stroke-width="1.6"/></svg>
                            {{ $nursery->location }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap gap-4 text-sm text-white/90">
                @if ($nursery->contact_phone)
                    <a href="tel:{{ $nursery->contact_phone }}" class="flex items-center gap-1.5 rounded-full px-4 py-2" style="background:rgba(255,255,255,0.12);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.5.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.9 21 3 13.1 3 3.4c0-.6.4-1 1-1h3.4c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.5.1.4 0 .8-.2 1L6.6 10.8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                        {{ $nursery->contact_phone }}
                    </a>
                @endif
                @if ($nursery->contact_email)
                    <a href="mailto:{{ $nursery->contact_email }}" class="flex items-center gap-1.5 rounded-full px-4 py-2" style="background:rgba(255,255,255,0.12);">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M3 6h18v12H3V6Zm0 0 9 7 9-7" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                        {{ $nursery->contact_email }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if ($nursery->description)
        <p class="mx-auto mt-6 max-w-2xl text-center text-sm leading-relaxed sm:text-base" style="color:var(--ink-soft);">
            {{ $nursery->description }}
        </p>
    @endif

    <div class="mt-10 mb-6 flex items-center justify-between">
        <h2 class="q-headline text-2xl font-semibold" style="color:var(--moss);">Available plants</h2>
        <span class="q-chip px-3 py-1 text-xs">{{ $nursery->plants->count() }} {{ Str::plural('plant', $nursery->plants->count()) }}</span>
    </div>

    @if ($nursery->plants->isEmpty())
        <p style="color:var(--ink-soft);">This nursery has no plants listed yet.</p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
            @foreach ($nursery->plants as $plant)
                <div class="q-card fn-rise flex flex-col overflow-hidden" style="animation-delay: {{ min($loop->index * 60, 600) }}ms">
                    <a href="{{ route('plants.show', $plant) }}" class="block">
                        @include('partials.plant-photo', ['plant' => $plant, 'wrapClass' => 'aspect-[4/3]', 'iconSize' => 44])
                    </a>

                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex flex-wrap gap-1.5">
                            @if ($plant->category)
                                <span class="q-chip px-2 py-0.5 text-[11px] uppercase tracking-wide">{{ Str::headline($plant->category) }}</span>
                            @endif
                        </div>

                        <a href="{{ route('plants.show', $plant) }}" class="mt-2 block">
                            <h3 class="font-semibold leading-snug hover:underline" style="color:var(--ink);">{{ $plant->name }}</h3>
                            @if ($plant->scientific_name)
                                <p class="text-sm italic" style="color:var(--ink-soft);">{{ $plant->scientific_name }}</p>
                            @endif
                        </a>

                        {{-- Price is one of the two things a scanning eye should catch — give it weight. --}}
                        <p class="mt-2 flex items-baseline gap-1.5">
                            <span class="text-lg font-bold" style="color:var(--moss-dark);">NPR {{ number_format($plant->effective_price, 2) }}</span>
                            @if ($plant->offer_price !== null && $plant->selling_price !== null)
                                <span class="text-xs font-normal line-through" style="color:var(--ink-soft);">{{ number_format($plant->selling_price, 2) }}</span>
                            @endif
                        </p>

                        {{-- Primary action, pinned to the bottom so cards of uneven text height stay aligned. --}}
                        <form method="POST" action="{{ route('bag.items.store') }}" class="mt-3 flex items-center gap-2 pt-1"
                              data-bag-toast-form data-plant-name="{{ $plant->name }}">
                            @csrf
                            <input type="hidden" name="plant_id" value="{{ $plant->id }}">

                            <div class="flex items-center rounded-lg" style="border:1px solid var(--line);">
                                <button type="button" onclick="fnAdjustQty(this,-1)" class="px-2.5 py-1.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Decrease quantity">−</button>
                                <input type="number" name="quantity" value="1" min="1"
                                       class="w-9 border-0 bg-transparent p-0 text-center text-sm focus:ring-0" style="color:var(--ink);">
                                <button type="button" onclick="fnAdjustQty(this,1)" class="px-2.5 py-1.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Increase quantity">+</button>
                            </div>

                            <button type="submit" class="q-btn-primary flex-1 rounded-lg px-3 py-2 text-sm font-semibold">
                                Add to bag
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
