{{-- A link when it has an href, otherwise a button. Variants: primary, secondary, inverse, outline-inverse. --}}
@props(['href' => null, 'variant' => 'primary', 'small' => false, 'type' => 'button'])

@php
    // Full class names, so Tailwind finds them.
    $classes = ['btn', 'btn-sm' => $small, match ($variant) {
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'inverse' => 'btn-inverse',
        'outline-inverse' => 'btn-outline-inverse',
    }];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
