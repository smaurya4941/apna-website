{{--
    A stored picture. Uploads come with a small copy, and the browser picks one with "sizes".
    "eager" is for the main picture at the top of a page; all others load when they come into view.
--}}
@props(['path', 'alt' => '', 'sizes' => '100vw', 'eager' => false])

@php $srcset = \App\Support\Media::srcset($path); @endphp

<img src="{{ \App\Support\Media::url($path) }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}"
    @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" {{ $attributes }}>
