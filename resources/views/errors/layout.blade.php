{{-- For errors where the database or the built CSS may be unavailable, so this page needs neither. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ config('company.name') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; background: #f8fafc; color: #475569; font: 1.125rem/1.6 ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
        header { padding: 1.25rem 1.5rem; background: #fff; border-bottom: 1px solid #e2e8f0; }
        header a { display: inline-flex; align-items: center; gap: .625rem; color: #0b1f3a; font-size: 1.25rem; font-weight: 800; text-decoration: none; }
        main { flex: 1; display: flex; flex-direction: column; justify-content: center; width: 100%; max-width: 42rem; margin: 0 auto; padding: 3rem 1.5rem; }
        h1 { margin: 0; color: #0b1f3a; font-size: clamp(2rem, 1.4rem + 3vw, 3rem); line-height: 1.1; letter-spacing: -.02em; }
        p { margin: 1.25rem 0 0; }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
        .button { display: inline-flex; align-items: center; min-height: 3rem; padding: .5rem 1.5rem; border: 1px solid #047857; border-radius: .5rem; background: #047857; color: #fff; font-size: 1rem; font-weight: 600; text-decoration: none; }
        .button:hover { background: #0b1f3a; }
        .button-light { border-color: #cbd5e1; background: #fff; color: #0b1f3a; }
        .button-light:hover { border-color: #047857; background: #fff; color: #047857; }
        a:focus-visible { outline: 2px solid #047857; outline-offset: 2px; }
        small { display: block; margin-top: 2.5rem; font-size: .875rem; color: #64748b; }
    </style>
</head>
<body>
    <header>
        <a href="/">
            @if (config('company.name') === config('company.logo_name'))
                <img src="/images/logo.svg" alt="{{ config('company.name') }}" width="233" height="36">
            @else
                <img src="/images/logo-mark.svg" alt="" width="58" height="36"> {{ config('company.name') }}
            @endif
        </a>
    </header>
    <main>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="/" class="button">Go to the homepage</a>
            <a href="{{ config('company.phone_url') }}" class="button button-light">Call {{ config('company.phone') }}</a>
        </div>
        <small>Error @yield('code')</small>
    </main>
</body>
</html>
