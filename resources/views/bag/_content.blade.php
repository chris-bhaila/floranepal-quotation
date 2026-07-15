{{--
    Bag body — shared between the standalone /bag page (full-page fallback
    for no-JS visitors and direct links) and the bag modal, which fetches
    this exact markup over AJAX. Keeping one template means item add/update/
    remove behavior can't drift between the two entry points.

    Params:
      $cart — the QuoteCart, with items.plant.nursery eager loaded.
--}}
<span id="bag-sync-data" class="hidden" data-count="{{ $cart->items->sum('quantity') }}" data-total="{{ $cart->total() }}"></span>

<h1 class="q-headline mb-1 text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">Your bag</h1>
<p class="mb-8 text-sm" style="color:var(--ink-soft);">Review your selection before requesting a quote.</p>

@if ($cart->items->isEmpty())
    <p style="color:var(--ink-soft);">
        Your bag is empty.
        <a href="{{ route('nurseries.index') }}" class="font-medium" style="color:var(--sage);">Browse nurseries</a>.
    </p>
@else
    <div class="grid gap-8 lg:grid-cols-3 lg:items-start">
        {{-- Items, grouped by nursery so a multi-nursery quote reads clearly. --}}
        <div class="flex flex-col gap-8 lg:col-span-2">
            @foreach ($cart->items->groupBy('plant.nursery_id') as $nurseryItems)
                @php $groupNursery = $nurseryItems->first()->plant->nursery @endphp
                <section>
                    <div class="mb-4 flex items-center justify-between border-b pb-3" style="border-color:var(--line);">
                        <h2 class="q-headline flex items-center gap-2 text-lg font-semibold" style="color:var(--moss);">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $groupNursery->name }}
                        </h2>
                        <a href="{{ route('nurseries.show', $groupNursery) }}" class="text-xs font-medium" style="color:var(--sage);">View nursery</a>
                    </div>

                    <div class="flex flex-col gap-3">
                        @foreach ($nurseryItems as $item)
                            <div class="q-card p-4">
                                <div class="flex gap-3 sm:gap-4">
                                    <a href="{{ route('plants.show', $item->plant) }}" class="shrink-0">
                                        @include('partials.plant-photo', ['plant' => $item->plant, 'wrapClass' => 'h-16 w-16 shrink-0 rounded-lg', 'iconSize' => 24])
                                    </a>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <a href="{{ route('plants.show', $item->plant) }}" class="truncate font-semibold hover:underline" style="color:var(--ink);">
                                                    {{ $item->plant->name }}
                                                </a>
                                                @if ($item->plant->category)
                                                    <p class="text-sm" style="color:var(--ink-soft);">{{ Str::headline($item->plant->category) }}</p>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('bag.items.destroy', $item) }}" data-bag-form>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="shrink-0 text-xs font-medium" style="color:#B4483A;">Remove</button>
                                            </form>
                                        </div>

                                        <div class="mt-3 flex items-center justify-between gap-3">
                                            <form method="POST" action="{{ route('bag.items.update', $item) }}" class="flex items-center gap-2" data-bag-form>
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex items-center rounded-lg" style="border:1px solid var(--line);">
                                                    <button type="button" onclick="fnAdjustQty(this,-1)" class="px-2.5 py-1.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Decrease quantity">−</button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                                           class="w-9 border-0 bg-transparent p-0 text-center text-sm focus:ring-0" style="color:var(--ink);">
                                                    <button type="button" onclick="fnAdjustQty(this,1)" class="px-2.5 py-1.5 text-sm font-medium" style="color:var(--ink-soft);" aria-label="Increase quantity">+</button>
                                                </div>
                                                <button type="submit" class="text-xs font-medium" style="color:var(--sage);">Update</button>
                                            </form>

                                            <div class="text-right">
                                                <p class="text-xs" style="color:var(--ink-soft);">NPR {{ number_format($item->plant->effective_price, 2) }} each</p>
                                                <p class="font-semibold" style="color:var(--ink);">
                                                    NPR {{ number_format($item->quantity * $item->plant->effective_price, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        {{-- Order summary --}}
        <aside class="lg:sticky lg:top-24">
            <div class="rounded-[1.5rem] p-6 sm:p-7" style="background:var(--moss-tint);">
                <h2 class="q-headline text-lg font-semibold" style="color:var(--moss-dark);">Order summary</h2>
                <div class="mt-4 flex items-center justify-between text-sm" style="color:var(--moss-dark);">
                    <span>{{ $cart->items->sum('quantity') }} {{ Str::plural('item', $cart->items->sum('quantity')) }}</span>
                    <span>NPR {{ number_format($cart->total(), 2) }}</span>
                </div>
                <hr class="my-4" style="border-color:rgba(1,45,29,0.15);">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium" style="color:var(--moss-dark);">Estimated total</span>
                    <span class="q-headline text-2xl font-semibold" style="color:var(--moss-dark);">NPR {{ number_format($cart->total(), 2) }}</span>
                </div>
                <p class="mt-2 text-xs" style="color:var(--moss-dark); opacity:.75;">This is a quote only — nothing is ordered or charged.</p>
            </div>

            <a href="{{ route('nurseries.index') }}" class="mt-4 inline-block text-sm font-medium" style="color:var(--sage);">
                ← Continue browsing
            </a>
        </aside>
    </div>
@endif
