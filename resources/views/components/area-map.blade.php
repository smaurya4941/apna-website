{{--
    A saved picture of our area, so no map service follows our visitors. Shown only while the address matches it.
    "wide" is the large map across the page. The class sets the height.
--}}
@props(['wide' => false])

@php
    $locality = config('company.address.locality');
    $place = $locality.', '.config('company.address.country');
@endphp

@if (str_contains($locality, 'Sector 62'))
    <div {{ $attributes->class('relative overflow-hidden') }}>
        <img src="{{ asset('images/about/map-sector-62-noida'.($wide ? '-wide' : '').'.webp') }}" alt="Map of {{ $place }}" width="{{ $wide ? 1920 : 1000 }}" height="{{ $wide ? 540 : 390 }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
        <span class="absolute left-1/2 top-1/2 flex h-11 w-11 -translate-x-1/2 -translate-y-full items-center justify-center rounded-full bg-dark text-accent shadow-lg" aria-hidden="true"><x-icon name="pin" class="h-6 w-6" /></span>
        <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($place) }}" target="_blank" rel="noopener noreferrer" class="absolute left-3 top-3 rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary shadow hover:text-dark">Open in Maps</a>
        <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="absolute bottom-0 right-0 rounded-tl-lg bg-white/90 px-2 py-0.5 text-xs text-ink hover:underline">© OpenStreetMap contributors</a>
    </div>
@endif
