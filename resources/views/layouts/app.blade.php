<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="site motion-safe:scroll-smooth">
    <head>
        @include('partials.head-assets')

        @php
            $pageTitle = View::hasSection('title')
                ? html_entity_decode(View::getSection('title'), ENT_QUOTES) . ' | ' . config('company.name')
                : config('company.name') . ' | ' . config('company.tagline');
            $pageDescription = View::hasSection('meta_description')
                ? html_entity_decode(View::getSection('meta_description'), ENT_QUOTES)
                : config('company.description');
        @endphp

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $pageDescription }}">

        <!-- Open Graph -->
        <meta property="og:site_name" content="{{ config('company.name') }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        @hasSection('og_image')
            <meta property="og:image" content="@yield('og_image')">
        @endif

        @include('partials.organization-schema')
        @stack('schema')
    </head>
    <body class="min-w-[320px] bg-white font-sans text-slate-700 antialiased">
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
