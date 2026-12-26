<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head-assets')
    <meta name="robots" content="noindex, nofollow">

    <title>Staff login | {{ config('company.name') }}</title>
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center bg-slate-50 px-4 py-10">
        <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home">
            <x-application-logo tagline />
        </a>

        <main class="mt-8 w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
