{{--
    Plant photo with graceful fallback.

    Files live in FloraNepal's storage and are surfaced here via a filesystem
    symlink (storage/app/public/plants -> FloraNepal's plants dir), so the same
    asset('storage/plants/{image}') path FloraNepal uses resolves for us too.
    This assumes both apps share a filesystem — true side-by-side locally and in
    a shared-host deploy. If the file is missing or the column is null, we show a
    tinted leaf placeholder instead of a broken image (onerror handles both a
    404 and a dead symlink).

    Params:
      $plant     — the Plant model
      $wrapClass — extra classes on the frame (aspect ratio, rounding)
      $iconSize  — placeholder leaf size in px (default 40)
--}}
@php
    $wrapClass = $wrapClass ?? 'aspect-[4/3] rounded-lg';
    $iconSize  = $iconSize ?? 40;
    $hasImage  = filled($plant->image);
@endphp

<div class="q-photo {{ $wrapClass }}">
    @if ($hasImage)
        <img src="{{ asset('storage/plants/' . $plant->image) }}"
             alt="{{ $plant->name }}"
             loading="lazy"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
    @endif
    <div class="q-photo__ph" @if ($hasImage) style="display:none;" @endif aria-hidden="true">
        <svg width="{{ $iconSize }}" height="{{ $iconSize }}" viewBox="0 0 24 24" fill="none">
            <path d="M12 21V11m0 0C12 6 8 3 4 4c0 4 2.5 7 8 7zm0 0c0-5 4-8 8-7-1 4-3 7-8 7"
                  stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</div>
