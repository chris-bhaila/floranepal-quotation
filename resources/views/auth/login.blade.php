<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — FloraNepal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=EB+Garamond:ital,wght@0,500;0,600;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    @include('partials.design-tokens')

    <style>
        /* Oversized version of the leaf mark already used site-wide (nav bag
           icon, nursery card thumbnails) — reused here as line-art rather
           than introducing a new motif, so the login screen still reads as
           the same app on first paint. */
        .q-leaf-mark{
            position:absolute; color:#fff; opacity:.08;
            width:15rem; height:15rem; pointer-events:none;
        }
        @media (min-width: 640px){
            .q-leaf-mark{ width:22rem; height:22rem; }
        }
        @media (min-width: 768px){
            .q-leaf-mark{ width:34rem; height:34rem; }
        }
        @media (prefers-reduced-motion: no-preference){
            .q-leaf-mark{ animation:fn-rise 1.1s cubic-bezier(.2,.7,.3,1) both; }
        }
    </style>
</head>
<body class="min-h-screen" style="background:var(--paper);">

    <div class="grid min-h-screen md:grid-cols-2">
        {{-- ── Hero panel — mirrors the gradient hero already used on the nursery
             show page, so login reads as part of the same visual system. ── --}}
        <div class="relative flex min-h-[38vh] flex-col justify-between overflow-hidden px-8 py-10 sm:px-12 sm:py-12 md:min-h-screen md:py-16"
             style="background:linear-gradient(135deg, var(--moss) 0%, var(--moss-dark) 100%);">

            <svg class="q-leaf-mark -right-10 -top-10 sm:-right-16 sm:-top-14 md:-right-24 md:-top-16" viewBox="0 0 24 24" fill="none">
                <path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7" stroke="currentColor" stroke-width="0.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <svg class="q-leaf-mark -bottom-16 -left-14 rotate-12 sm:-bottom-28 sm:-left-24 md:-bottom-40 md:-left-32" viewBox="0 0 24 24" fill="none" style="animation-delay:120ms;">
                <path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7" stroke="currentColor" stroke-width="0.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <a href="{{ route('login') }}" class="fn-rise relative z-10 flex items-center gap-2">
                <img src="{{ asset('images/floranepal_logo_only.png') }}" alt="" width="40" height="40" class="h-10 w-10">
                <span class="q-headline text-lg font-semibold text-white">FloraNepal</span>
            </a>

            <div class="fn-rise relative z-10 max-w-md" style="animation-delay:80ms;">
                <h1 class="q-headline text-3xl font-semibold leading-tight text-white sm:text-4xl md:text-5xl">
                    Bring the nursery to you.
                </h1>
                <p class="mt-4 text-sm leading-relaxed text-white/80 sm:text-base">
                    Browse real nurseries, build a bag of the plants you want, and send the list straight to the seller — no storefront, no checkout, just a faster way to ask.
                </p>
            </div>

            <p class="fn-rise relative z-10 text-xs text-white/60" style="animation-delay:160ms;">
                &copy; {{ date('Y') }} FloraNepal
            </p>
        </div>

        {{-- ── Sign-in panel ── --}}
        <div class="flex flex-1 items-center justify-center px-6 py-12 sm:px-12">
            <div class="fn-rise w-full max-w-sm" style="animation-delay:100ms;">
                <p class="text-xs font-semibold uppercase tracking-[0.14em]" style="color:var(--sage);">Welcome</p>
                <h2 class="q-headline mt-2 text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">Sign in to continue</h2>
                <p class="mt-3 text-sm leading-relaxed" style="color:var(--ink-soft);">
                    Your Google account keeps your bag and quote requests tied to you, so they're there next time you visit.
                </p>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl p-4 text-sm" style="background:#FBEAE7; color:#B4483A;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <a href="{{ route('auth.google.redirect') }}"
                   class="q-tap q-card mt-8 flex items-center justify-center gap-3 rounded-full px-6 py-3.5 text-sm font-semibold"
                   style="color:var(--ink);">
                    <svg width="18" height="18" viewBox="0 0 18 18">
                        <path fill="#4285F4" d="M17.64 9.2c0-.64-.06-1.25-.16-1.84H9v3.48h4.84a4.14 4.14 0 0 1-1.8 2.72v2.26h2.9c1.7-1.57 2.7-3.88 2.7-6.62z"/>
                        <path fill="#34A853" d="M9 18c2.43 0 4.47-.8 5.96-2.18l-2.9-2.26c-.81.54-1.84.86-3.06.86-2.35 0-4.34-1.59-5.05-3.72H.96v2.33A9 9 0 0 0 9 18z"/>
                        <path fill="#FBBC05" d="M3.95 10.7A5.4 5.4 0 0 1 3.68 9c0-.59.1-1.17.27-1.7V4.97H.96A9 9 0 0 0 0 9c0 1.45.35 2.83.96 4.03l2.99-2.33z"/>
                        <path fill="#EA4335" d="M9 3.58c1.32 0 2.51.46 3.44 1.35l2.58-2.58C13.46.89 11.43 0 9 0A9 9 0 0 0 .96 4.97l2.99 2.33C4.66 5.17 6.65 3.58 9 3.58z"/>
                    </svg>
                    Continue with Google
                </a>

                <p class="mt-6 text-xs leading-relaxed" style="color:var(--ink-soft);">
                    This is a quote request tool — no purchases or payments happen through FloraNepal. A nursery will follow up with you directly.
                </p>
            </div>
        </div>
    </div>

</body>
</html>
