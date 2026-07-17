<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Plant Quotes</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=EB+Garamond:ital,wght@0,500;0,600;1,400&display=swap" rel="stylesheet">

    {{-- Assumes Tailwind is already wired up via Vite, same as the existing views --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        {{--
            Botanica Modern palette, lifted from the FloraNepal Stitch design
            (Plant Nursery Marketplace project) and mapped onto the variable
            names the existing views already use, so no downstream markup
            needed to change just to pick up the new look.
        --}}
        :root{
            --paper:     #F8F9FA;  /* surface / background */
            --surface:   #FFFFFF;  /* surface-container-lowest — card background */
            --ink:       #191C1D;  /* on-background */
            --ink-soft:  #414844;  /* on-surface-variant */
            --line:      #E1E3E4;  /* outline-variant, softened */
            --moss:      #012D1D;  /* primary (Forest) — headings, high-emphasis actions */
            --moss-dark: #274E3D;  /* on-primary-fixed-variant — hover/darker accent text */
            --moss-tint: #CEE9D3;  /* tertiary-fixed (Sprout) — badges, tinted fills */
            --sage:      #0E6C4A;  /* secondary (Sage) — links, secondary accents */
            --font-head: 'EB Garamond', ui-serif, Georgia, serif;
            --font-body: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        body{ font-family:var(--font-body); background:var(--paper); color:var(--ink); }
        h1, h2, h3, .q-headline{ font-family:var(--font-head); letter-spacing:-0.01em; }

        /* ── Reusable card / interaction primitives ──
           Kept as real classes (not inline styles) so :hover AND :active work —
           :active gives a satisfying tap pulse on touch, where :hover never fires. */
        .q-card{
            background:var(--surface); border:1px solid var(--line);
            border-radius:1.25rem; box-shadow:0 1px 2px rgba(1,45,29,0.03);
            transition:box-shadow .2s ease, border-color .2s ease, transform .2s ease;
        }
        .q-card:hover, .q-card--lift:hover{
            border-color:var(--moss);
            box-shadow:0 12px 30px -10px rgba(1,45,29,0.15);
            transform:translateY(-2px);
        }

        /* Plant photo frame + placeholder. Photo eases in a slight zoom on card hover. */
        .q-photo{ position:relative; overflow:hidden; background:var(--moss-tint); }
        .q-photo img{ width:100%; height:100%; object-fit:cover; display:block; transition:transform .35s ease; }
        .q-card:hover .q-photo img, .q-card--lift:hover .q-photo img{ transform:scale(1.04); }
        .q-photo__ph{ position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:var(--moss); opacity:.55; }

        /* Primary action — hover deepens, :active pulses (works on mobile tap). */
        .q-btn-primary{
            background:var(--moss); color:#fff;
            transition:background .15s ease, transform .1s ease;
        }
        .q-btn-primary:hover{ background:var(--moss-dark); }
        .q-btn-primary:active{ background:var(--moss-dark); transform:scale(.97); }

        /* Secondary action — outlined, fills on hover, pulses on tap. */
        .q-btn-outline{
            border:1.5px solid var(--moss); color:var(--moss); background:transparent;
            transition:background .15s ease, color .15s ease, transform .1s ease;
        }
        .q-btn-outline:hover{ background:var(--moss); color:#fff; }
        .q-btn-outline:active{ transform:scale(.97); }

        /* Action on a dark/tinted surface — light fill, deepens on hover. */
        .q-btn-onmoss{
            background:#fff; color:var(--moss);
            transition:background .15s ease, transform .1s ease;
        }
        .q-btn-onmoss:hover{ background:var(--moss-tint); }
        .q-btn-onmoss:active{ transform:scale(.97); }

        /* Bag trigger pill (nav) — darkens on hover, scale-taps via .q-tap. */
        .q-btn-bag{
            background:var(--moss-tint); color:var(--moss-dark);
            transition:background .15s ease, transform .1s ease;
        }
        .q-btn-bag:hover{ background:#BEE0C8; }

        /* Destructive action — outlined in the bag's danger red, fills on hover. */
        .q-btn-danger{
            border:1.5px solid #B4483A; color:#B4483A; background:transparent;
            transition:background .15s ease, color .15s ease, transform .1s ease;
        }
        .q-btn-danger:hover{ background:#B4483A; color:#fff; }
        .q-btn-danger:active{ transform:scale(.97); }

        /* Pill chip — plant attributes (category, sunlight, water). */
        .q-chip{
            display:inline-flex; align-items:center; gap:.375rem;
            background:var(--moss-tint); color:var(--moss-dark);
            border-radius:9999px; font-weight:600;
        }

        /* ── Entrance: cards fade/rise in on load. Callers add an inline
           animation-delay so a grid of cards staggers instead of popping
           in all at once — see nurseries/plants/bag templates. ── */
        @keyframes fn-rise{
            from{ opacity:0; transform:translateY(14px); }
            to{ opacity:1; transform:translateY(0); }
        }
        .fn-rise{ animation:fn-rise .5s cubic-bezier(.2,.7,.3,1) both; }

        /* ── Value-change feedback: quantity/total numbers pulse when they update. ── */
        @keyframes fn-pulse{
            0%{ transform:scale(1); }
            35%{ transform:scale(1.14); color:var(--moss); }
            100%{ transform:scale(1); }
        }
        .fn-flash{ display:inline-block; animation:fn-pulse .4s ease; }

        /* ── Press feedback + correct cursor on every button, site-wide.
           Tailwind's Preflight resets <button> cursor to `default`, unlike
           <a>, which keeps the browser's native pointer cursor for free. ── */
        button:not(:disabled){
            cursor:pointer;
            transition:transform .1s ease;
        }
        button:not(:disabled):active{ transform:scale(.95); }

        /* Non-<button> tap targets (bag CTA links) get the same press feedback. */
        .q-tap{ transition:transform .1s ease; }
        .q-tap:active{ transform:scale(.96); }

        /* ── Mobile sticky bag bar: slide/fade in instead of snapping via
           display:none (Tailwind's `.hidden`, which can't be transitioned). ── */
        #mobile-bag-bar{
            transition:transform .3s ease, opacity .3s ease;
        }
        #mobile-bag-bar.q-bar-hidden{
            transform:translateY(100%);
            opacity:0;
            pointer-events:none;
        }

        /* ── Toast: brief confirmation for add-to-bag forms submitted outside
           the bag modal (nursery/plant pages) — fades in near the bottom of
           the screen and back out, without interrupting the page. ── */
        #fn-toast{
            opacity:0; transform:translateY(8px);
            transition:opacity .25s ease, transform .25s ease;
            pointer-events:none;
        }
        #fn-toast.fn-toast-visible{ opacity:1; transform:translateY(0); }

        /* Decorative motion only — press feedback and cursor above stay on. */
        @media (prefers-reduced-motion: reduce){
            .fn-rise{ animation:none; opacity:1; transform:none; }
            .q-card:hover, .q-card--lift:hover{ transform:none; }
            .q-card:hover .q-photo img, .q-card--lift:hover .q-photo img{ transform:none; }
            #mobile-bag-bar{ transition:opacity .3s ease; }
            #mobile-bag-bar.q-bar-hidden{ transform:none; }
            #fn-toast{ transition:opacity .25s ease; transform:none; }
        }
    </style>
</head>
<body class="min-h-screen pb-20 sm:pb-0">

    {{-- ── Top nav ── --}}
    <header class="sticky top-0 z-30" style="background:var(--paper); border-bottom:1px solid var(--line);">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-2 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/floranepal_logo_only.png') }}" alt="" width="50" height="50" class="h-[50px] w-[50px]">
                <span class="q-headline text-lg font-semibold" style="color:var(--moss);">FloraNepal</span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-4">
                {{-- Removed from the nav — "Browse nurseries" is still reachable from the home page CTA.
                <a href="{{ route('nurseries.index') }}"
                   class="hidden text-sm font-medium transition-colors sm:block"
                   style="color:{{ request()->routeIs('nurseries.*') ? 'var(--moss)' : 'var(--ink-soft)' }};">
                    Browse nurseries
                </a>
                --}}

                {{--
                    Opens the bag modal via JS (see fnOpenBagModal). The href
                    still points at the real /bag page so this degrades to a
                    normal navigation if JS fails, and so the link is a sane
                    target for anyone middle-clicking / opening in a new tab.
                --}}
                <a href="{{ route('bag.index') }}"
                   id="bag-trigger"
                   @unless (request()->routeIs('bag.index')) data-bag-modal-trigger @endunless
                   class="q-tap q-btn-bag flex items-center gap-2 rounded-full px-3.5 py-1.5 text-sm font-medium">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M6 8h12l-1 12H7L6 8Z M9 8V6a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Bag
                    <span id="bag-badge"
                          class="inline-flex h-5 min-w-5 items-center justify-center rounded-full px-1 text-center text-xs font-semibold leading-none text-white {{ ($globalCartCount ?? 0) > 0 ? '' : 'hidden' }}"
                          style="background:var(--moss);">{{ $globalCartCount ?? 0 }}</span>
                </a>
            </nav>
        </div>
    </header>

    {{-- ── Page content ── --}}
    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
        @yield('content')
    </main>

    {{-- ── Mobile sticky bag bar — hidden by default, toggled by JS as the cart changes ── --}}
    @unless (request()->routeIs('bag.index'))
        <div id="mobile-bag-bar"
             class="fixed inset-x-0 bottom-0 z-30 sm:hidden {{ ($globalCartCount ?? 0) > 0 ? '' : 'q-bar-hidden' }}"
             style="background:var(--surface); border-top:1px solid var(--line); box-shadow:0 -4px 16px rgba(0,0,0,0.06);">
            <a href="{{ route('bag.index') }}" data-bag-modal-trigger class="q-tap flex items-center justify-between px-4 py-3">
                <span class="text-sm" style="color:var(--ink-soft);">
                    <span id="mobile-bag-count">{{ $globalCartCount ?? 0 }} {{ Str::plural('item', $globalCartCount ?? 0) }}</span>
                    <span id="mobile-bag-total" class="font-semibold" style="color:var(--ink);">· NPR {{ number_format($globalCartTotal ?? 0, 2) }}</span>
                </span>
                <span class="rounded-full px-4 py-2 text-sm font-semibold text-white" style="background:var(--moss);">
                    View bag
                </span>
            </a>
        </div>
    @endunless

    {{-- ── Toast: confirms add-to-bag submitted from outside the bag modal
         (nursery/plant pages) — positioned above the mobile sticky bag bar
         so the two never overlap. Content is set by fnShowToast() in JS. ── --}}
    <div id="fn-toast"
         class="fixed inset-x-0 z-50 mx-auto w-fit max-w-[90vw] rounded-full px-4 py-2.5 text-center text-sm font-semibold text-white bottom-24 sm:bottom-6"
         style="background:var(--moss); box-shadow:0 8px 24px -6px rgba(1,45,29,0.35);"
         role="status" aria-live="polite"></div>

    {{-- ── Bag modal — populated over AJAX from the /bag route (see BagController + bag/_content.blade.php) ── --}}
    <div id="bag-modal" class="fixed inset-0 z-40 hidden" aria-hidden="true">
        <div id="bag-modal-backdrop" class="absolute inset-0" style="background:rgba(1,45,29,0.45);"></div>
        <div class="absolute inset-x-0 bottom-0 flex justify-center sm:inset-0 sm:items-center sm:p-6">
            <div class="relative w-full overflow-y-auto rounded-t-[1.5rem] sm:max-w-2xl sm:rounded-[1.5rem]"
                 style="background:var(--paper); max-height:88vh;"
                 role="dialog" aria-modal="true" aria-label="Your bag">
                <button type="button" id="bag-modal-close" aria-label="Close bag"
                        class="sticky top-3 z-10 float-right mr-3 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full"
                        style="background:var(--surface); color:var(--ink-soft); box-shadow:0 1px 3px rgba(0,0,0,0.1);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
                <div id="bag-modal-body" class="px-5 pb-8 pt-14 sm:px-8 sm:pt-16">
                    {{-- fetched fragment lands here --}}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Restarts the fn-pulse keyframe animation on an element (re-adding a
        // class already present doesn't restart it, hence the reflow forcing).
        function fnFlash(el) {
            if (!el) return;
            el.classList.remove('fn-flash');
            void el.offsetWidth;
            el.classList.add('fn-flash');
        }

        function fnAdjustQty(button, delta) {
            const wrap = button.parentElement;
            const input = wrap.querySelector('input[name="quantity"]');
            const next = Math.max(1, (parseInt(input.value || '1', 10) + delta));
            input.value = next;
            fnFlash(wrap);
        }

        // ── Bag modal ──────────────────────────────────────────────────
        const BAG_URL = @json(route('bag.index'));

        function fnSetCartBadge(count, total) {
            count = parseInt(count, 10) || 0;

            const badge = document.getElementById('bag-badge');
            if (badge) {
                if (badge.textContent !== String(count)) {
                    badge.textContent = count;
                    fnFlash(badge);
                }
                badge.classList.toggle('hidden', count <= 0);
            }

            const mobileBar = document.getElementById('mobile-bag-bar');
            if (mobileBar) {
                mobileBar.classList.toggle('q-bar-hidden', count <= 0);

                const countEl = document.getElementById('mobile-bag-count');
                const totalEl = document.getElementById('mobile-bag-total');
                const countText = count + ' ' + (count === 1 ? 'item' : 'items');
                const totalText = '· NPR ' + Number(total || 0).toFixed(2);

                if (countEl && countEl.textContent !== countText) {
                    countEl.textContent = countText;
                    fnFlash(countEl);
                }
                if (totalEl && totalEl.textContent !== totalText) {
                    totalEl.textContent = totalText;
                    fnFlash(totalEl);
                }
            }
        }

        function fnSyncCartFromFragment(container) {
            const sync = container.querySelector('#bag-sync-data');
            if (sync) {
                fnSetCartBadge(sync.dataset.count, sync.dataset.total);
            }
        }

        function fnOpenBagModal(event) {
            if (event) event.preventDefault();

            document.getElementById('bag-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            fnLoadBag();
        }

        function fnCloseBagModal() {
            document.getElementById('bag-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function fnLoadBag() {
            const body = document.getElementById('bag-modal-body');
            body.innerHTML = '<p class="py-16 text-center text-sm" style="color:var(--ink-soft);">Loading your bag…</p>';

            fetch(BAG_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => {
                    body.innerHTML = html;
                    fnSyncCartFromFragment(body);
                })
                .catch(() => {
                    body.innerHTML = '<p class="py-16 text-center text-sm" style="color:var(--ink-soft);">Couldn\'t load your bag. Please try again.</p>';
                });
        }

        document.addEventListener('click', function (event) {
            const trigger = event.target.closest('[data-bag-modal-trigger]');
            if (trigger) {
                fnOpenBagModal(event);
                return;
            }

            if (event.target.closest('#bag-modal-close') || event.target.id === 'bag-modal-backdrop') {
                fnCloseBagModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') fnCloseBagModal();
        });

        // Item add/update/remove forms inside the modal are submitted over
        // AJAX so the fragment can be swapped in place instead of navigating
        // the whole page away and closing the modal.
        document.addEventListener('submit', function (event) {
            const form = event.target.closest('#bag-modal-body form[data-bag-form]');
            if (!form) return;

            event.preventDefault();
            const body = document.getElementById('bag-modal-body');

            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                body: new FormData(form),
            })
                .then(response => response.text())
                .then(html => {
                    body.innerHTML = html;
                    fnSyncCartFromFragment(body);
                })
                .catch(() => {});
        });

        // ── In-page add-to-bag toast (nursery/plant pages, outside the modal) ──
        // Forms marked data-bag-toast-form submit via fetch instead of a full
        // page reload. The badge/mobile bar are updated from the server's own
        // #bag-sync-data fragment (the same one BagController::store returns
        // for any AJAX request) rather than from the submitted quantity, so
        // there's no optimistic-guess drift if a request silently fails —
        // the badge simply doesn't move until a request actually succeeds.
        let fnToastTimer = null;

        function fnShowToast(message) {
            const toast = document.getElementById('fn-toast');
            if (!toast) return;

            toast.textContent = message;
            toast.classList.add('fn-toast-visible');

            clearTimeout(fnToastTimer);
            fnToastTimer = setTimeout(() => toast.classList.remove('fn-toast-visible'), 2500);
        }

        document.addEventListener('submit', function (event) {
            const form = event.target.closest('form[data-bag-toast-form]');
            if (!form) return;

            event.preventDefault();

            const quantity = form.querySelector('input[name="quantity"]')?.value || '1';
            const plantName = form.dataset.plantName || 'item';

            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                body: new FormData(form),
            })
                .then(response => {
                    if (!response.ok) throw new Error('request failed');
                    return response.text();
                })
                .then(html => {
                    const fragment = new DOMParser().parseFromString(html, 'text/html');
                    fnSyncCartFromFragment(fragment);
                    fnShowToast('Added ' + quantity + ' ' + plantName + ' to your bag');
                })
                .catch(() => {
                    fnShowToast("Couldn't add to bag — please try again.");
                });
        });
    </script>
</body>
</html>