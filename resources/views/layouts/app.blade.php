<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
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
    <body class="font-sans antialiased text-gray-900 bg-white transition-colors duration-200 overflow-x-hidden min-w-[320px]">
        
        <!-- Public Navigation / Header -->
        @include('partials.navbar')

        <!-- Page Content -->
        <main>
            @yield('content')
            @isset($slot)
                {{ $slot }}
            @endisset
        </main>

        <!-- Footer -->
        @include('partials.footer')

        
        <x-whatsapp-button />
    </body>
</html>
