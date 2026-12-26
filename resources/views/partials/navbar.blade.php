@php
    // Route, pattern for the current page, label.
    $menu = [
        ['home', 'home', 'Home'],
        ['services.index', 'services*', 'Services'],
        ['portfolio', 'portfolio*', 'Work'],
        ['team', 'team', 'Team'],
        ['about', 'about', 'About'],
        ['blog.index', 'blog*', 'Blog'],
        ['contact', 'contact', 'Contact'],
    ];
@endphp

<div x-data="{
        open: false,
        init() {
            window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => { if (event.matches) this.open = false })
        },
        close() {
            if (! this.open) return
            this.open = false
            this.$refs.toggle.focus()
        },
     }"
     x-effect="document.body.classList.toggle('overflow-hidden', open); document.getElementById('page').inert = open"
     @keydown.escape.window="close()"
     class="sticky top-0 z-50">

    <header class="border-b border-slate-200 bg-white">
        <div class="container-site flex h-16 items-center justify-between gap-4 lg:h-20">
            <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home" class="rounded-lg"><x-application-logo /></a>

            <nav aria-label="Main" class="hidden items-center gap-1 lg:flex">
                @foreach ($menu as [$route, $pattern, $label])
                    <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                       class="rounded-lg px-3 py-2.5 text-[0.9375rem] font-medium transition-colors hover:text-primary {{ request()->routeIs($pattern) ? 'text-primary' : 'text-slate-700' }}">{{ $label }}</a>
                @endforeach
                <x-button :href="route('estimator')" small class="ml-4">Get a Quote</x-button>
            </nav>

            <div class="flex items-center gap-1 lg:hidden">
                <a href="{{ config('company.phone_url') }}" aria-label="Call {{ config('company.name') }}" class="flex h-11 w-11 items-center justify-center rounded-lg text-dark hover:text-primary">
                    <x-icon name="phone" class="h-5 w-5" />
                </a>
                <button type="button" x-ref="toggle" @click="open = ! open" aria-expanded="false" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                        class="-mr-2.5 flex h-11 w-11 items-center justify-center rounded-lg text-dark hover:text-primary">
                    <span class="sr-only">Menu</span>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                        <path x-show="! open" d="M4 7h16M4 12h16M4 17h16"></path>
                        <path x-show="open" x-cloak d="M6 6l12 12M18 6 6 18"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <nav id="mobile-menu" aria-label="Mobile" x-show="open" x-cloak x-transition.opacity.duration.150ms
         class="absolute inset-x-0 top-full h-[calc(100dvh-4rem)] overflow-y-auto bg-white lg:hidden">
        <div class="container-site flex min-h-full flex-col pb-8 pt-2">
            <ul class="divide-y divide-slate-200">
                @foreach ($menu as [$route, $pattern, $label])
                    <li>
                        <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif @click="open = false"
                           class="flex min-h-[3.5rem] items-center text-lg font-semibold {{ request()->routeIs($pattern) ? 'text-primary' : 'text-dark' }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-auto grid gap-3 pt-8">
                <x-button :href="route('estimator')">Get a Quote</x-button>
                <x-button :href="config('company.phone_url')" variant="secondary"><x-icon name="phone" class="h-5 w-5" /> {{ config('company.phone') }}</x-button>
            </div>
        </div>
    </nav>
</div>
