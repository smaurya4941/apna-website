{{-- A photo, or the initials when there is none. Size and text size come from the class attribute. --}}
@props(['url' => null, 'initials', 'alt' => ''])

@if ($url)
    <img src="{{ $url }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->class('shrink-0 rounded-full object-cover') }}>
@else
    <span aria-hidden="true" {{ $attributes->class('inline-flex shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700') }}>{{ $initials }}</span>
@endif
