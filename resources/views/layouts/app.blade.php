<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="site motion-safe:scroll-smooth">
    <head>
        @include('partials.head-assets', ['fonts' => [
            '@fontsource-variable/dm-sans/files/dm-sans-latin-wght-normal.woff2',
            '@fontsource/ubuntu/files/ubuntu-latin-500-normal.woff2',
        ]])

        {{--
            Sections a page can set: title, meta_description, canonical, robots, og_type,
            share_image (a stored picture, see App\Support\Media).
        --}}
        @php
            $section = fn (string $name) => html_entity_decode(trim(View::getSection($name, '')), ENT_QUOTES);

            $pageTitle = $section('title') !== ''
                ? $section('title') . ' | ' . config('company.name')
                : config('company.name') . ' | ' . config('company.tagline');
            $pageDescription = $section('meta_description') ?: config('company.description');
            $robots = $section('robots') ?: 'index, follow, max-image-preview:large';
            $canonical = $section('canonical') ?: \App\Support\Seo::canonical();
            $shareImage = \App\Support\Seo::image($section('share_image'));
        @endphp

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $pageDescription }}">
        <meta name="robots" content="{{ $robots }}">
        @unless (str_contains($robots, 'noindex'))
            <link rel="canonical" href="{{ $canonical }}">
        @endunless

        <!-- Link previews: WhatsApp, LinkedIn, Facebook, X -->
        <meta property="og:site_name" content="{{ config('company.name') }}">
        <meta property="og:type" content="{{ $section('og_type') ?: 'website' }}">
        <meta property="og:locale" content="en_IN">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:image" content="{{ $shareImage['url'] }}">
        @if ($shareImage['width'])
            <meta property="og:image:width" content="{{ $shareImage['width'] }}">
            <meta property="og:image:height" content="{{ $shareImage['height'] }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">
        @stack('meta')

        <x-json-ld :data="\App\Support\StructuredData::organization()" />
        @stack('schema')
    </head>
    <body class="min-w-[320px] bg-white font-sans text-ink antialiased">
        <a href="#main" class="sr-only z-[70] rounded-lg bg-white px-4 py-3 font-semibold text-primary shadow-lg focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

        @include('partials.navbar')

        {{-- Switched off for keyboard and screen readers while the mobile menu is open. --}}
        <div id="page">
            <main id="main" tabindex="-1" class="outline-none">
                @yield('content')
                @isset($slot)
                    {{ $slot }}
                @endisset
            </main>

            @include('partials.footer')

            <x-whatsapp-button />
        </div>
    </body>
</html>
