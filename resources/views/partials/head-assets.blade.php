{{-- Shared by the public, admin and login layouts. "script" is the JavaScript entry file. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#ffffff">

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

<link rel="preload" href="{{ Vite::asset('node_modules/@fontsource-variable/figtree/files/figtree-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

@vite(['resources/css/app.css', $script ?? 'resources/js/app.js'])
