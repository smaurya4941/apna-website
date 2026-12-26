{{-- Structured data for search engines: one item, or a list of items. Built in App\Support\StructuredData. --}}
@props(['data'])

@php
    $content = array_is_list($data) ? ['@context' => 'https://schema.org', '@graph' => $data] : ['@context' => 'https://schema.org', ...$data];
@endphp
@if ($data)
<script type="application/ld+json">{!! json_encode($content, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR) !!}</script>
@endif
