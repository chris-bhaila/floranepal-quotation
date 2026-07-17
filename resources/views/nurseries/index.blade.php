@extends('layouts.app')

@section('title', 'Nurseries')

@section('content')
    {{-- Hero — editorial headline + search, mirrors the Stitch "Marketplace Home" screen --}}
    <div class="mb-10 text-center">
        <h1 class="q-headline text-3xl font-semibold sm:text-4xl" style="color:var(--moss);">Find your next green companion</h1>
        <p class="mx-auto mt-2 max-w-lg text-sm sm:text-base" style="color:var(--ink-soft);">Browse plants from nurseries near you and build a quote — no account needed.</p>

        <form method="GET" action="{{ route('nurseries.index') }}" class="relative mx-auto mt-6 max-w-xl">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2" style="color:var(--ink-soft);">
                <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/>
                <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Search nurseries by name or location…"
                class="w-full rounded-xl border-0 py-3.5 pl-11 pr-24 text-sm shadow-sm focus:outline-none focus:ring-2"
                style="background:var(--surface); color:var(--ink); box-shadow:0 1px 2px rgba(1,45,29,0.05); --tw-ring-color:var(--moss);"
            >
            <button type="submit"
                    class="q-btn-primary absolute right-1.5 top-1/2 -translate-y-1/2 rounded-lg px-4 py-2 text-xs font-semibold">
                Search
            </button>
        </form>

        @if ($search !== '')
            <p class="mt-3 text-xs" style="color:var(--ink-soft);">
                {{ $nurseries->total() }} {{ Str::plural('result', $nurseries->total()) }} for “{{ $search }}”
                — <a href="{{ route('nurseries.index') }}" class="font-medium" style="color:var(--sage);">clear search</a>
            </p>
        @endif
    </div>

    @if ($nurseries->isEmpty())
        <p class="text-center" style="color:var(--ink-soft);">
            @if ($search !== '')
                No nurseries match “{{ $search }}”.
            @else
                No nurseries available right now.
            @endif
        </p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
            @foreach ($nurseries as $nursery)
                <a href="{{ route('nurseries.show', $nursery) }}"
                   class="q-card fn-rise block overflow-hidden"
                   style="animation-delay: {{ min($loop->index * 60, 600) }}ms">
                    {{-- Tinted header strip gives each nursery a bit of identity without needing uploaded imagery. --}}
                    <div class="flex items-center gap-3 px-5 py-5" style="background:var(--moss-tint);">
                        @php $thumbPlant = $nursery->plants->first(); @endphp
                        <span class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full shadow-sm" style="background:var(--surface); color:var(--moss);">
                            @if ($thumbPlant)
                                {{-- Falls back to the leaf icon below on a broken/missing file, same as partials.plant-photo. --}}
                                <img src="{{ asset('storage/plants/' . $thumbPlant->image) }}"
                                     alt=""
                                     loading="lazy"
                                     class="absolute inset-0 h-full w-full object-cover"
                                     onerror="this.remove();">
                            @endif
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                                <path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <h2 class="q-headline min-w-0 text-lg font-semibold leading-snug" style="color:var(--moss);">{{ $nursery->name }}</h2>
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

        @if ($nurseries->hasPages())
            <div class="mt-10">
                {{ $nurseries->onEachSide(1)->links('pagination.floranepal') }}
            </div>
        @endif
    @endif
@endsection
