{{--
    Botanica Modern design tokens — shared between the authenticated app shell
    (layouts/app.blade.php) and standalone pre-auth pages (auth/login) so the
    palette/type/button primitives never drift between the two.
--}}
<style>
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
