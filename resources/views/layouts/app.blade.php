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

    @include('partials.design-tokens')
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

                @auth
                    {{-- Account menu — click-toggled panel, closed by an outside
                         click/Escape via the same listener pattern used for the
                         bag modal below. --}}
                    <div class="relative">
                        <button type="button" id="account-menu-trigger" aria-haspopup="true" aria-expanded="false"
                                class="q-tap flex items-center gap-2 rounded-full py-1 pl-1 pr-2.5 sm:pr-3"
                                style="border:1px solid var(--line);">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-semibold" style="background:var(--moss-tint); color:var(--moss-dark);">
                                {{ Str::substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="hidden max-w-[8rem] truncate text-sm font-medium sm:block" style="color:var(--ink);">
                                {{ auth()->user()->name }}
                            </span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" style="color:var(--ink-soft);">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>

                        <div id="account-menu" class="q-card absolute right-0 top-full z-20 mt-2 hidden w-52 overflow-hidden py-1.5">
                            <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm" style="color:var(--ink);">Profile</a>
                            <a href="{{ route('inquiries.index') }}" class="block px-4 py-2 text-sm" style="color:var(--ink);">My inquiries</a>
                            <div class="my-1 border-t" style="border-color:var(--line);"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-left text-sm" style="color:#B4483A;">Log out</button>
                            </form>
                        </div>
                    </div>
                @endauth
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
            if (event.key === 'Escape') {
                fnCloseBagModal();
                fnCloseAccountMenu();
            }
        });

        // ── Account menu — same click-to-toggle / outside-click-to-close
        // pattern as the bag modal above, kept in its own small handler
        // since it's a plain dropdown rather than a full modal. ──
        function fnCloseAccountMenu() {
            const menu = document.getElementById('account-menu');
            const trigger = document.getElementById('account-menu-trigger');
            if (!menu || menu.classList.contains('hidden')) return;

            menu.classList.add('hidden');
            trigger.setAttribute('aria-expanded', 'false');
        }

        document.addEventListener('click', function (event) {
            const trigger = event.target.closest('#account-menu-trigger');
            const menu = document.getElementById('account-menu');
            if (!menu) return;

            if (trigger) {
                const isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden', isOpen);
                trigger.setAttribute('aria-expanded', String(!isOpen));
                return;
            }

            if (!event.target.closest('#account-menu')) {
                fnCloseAccountMenu();
            }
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