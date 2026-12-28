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
        stuck: window.scrollY > 60,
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
     @scroll.window.passive="stuck = window.scrollY > 60"
     class="on-primary pointer-events-none sticky top-0 z-50 h-24 lg:h-[158px]">

    {{-- A rounded bar at the top of the page. It becomes a full-width bar after scrolling. --}}
    <header class="pointer-events-auto bg-dark text-white transition-all duration-300"
            :class="stuck || open ? 'shadow-lg' : 'mx-4 translate-y-4 rounded-[20px] lg:mx-[30px] lg:translate-y-[30px] lg:rounded-panel'">
        <div class="flex h-16 items-center justify-between gap-2 px-4 sm:px-5 lg:h-[88px] xl:h-[98px] xl:px-[30px] 2xl:px-14">
            <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home" class="flex rounded-lg"><x-application-logo inverse /></a>

            <nav aria-label="Main" class="hidden lg:block">
                <ul class="flex items-center">
                    @foreach ($menu as [$route, $pattern, $label])
                        <li class="group relative">
                            <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                               class="flex items-center gap-1.5 px-2.5 py-6 font-heading font-medium transition-colors hover:text-accent xl:px-3.5 2xl:px-5 {{ request()->routeIs($pattern) ? 'text-accent' : 'text-white' }}">{{ $label }}
                                @if ($route === 'services.index' && $serviceGroups->isNotEmpty())
                                    <x-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform group-hover:rotate-180" />
                                @endif
                            </a>
                            @if ($route === 'services.index' && $serviceGroups->isNotEmpty())
                                <ul class="invisible absolute left-0 top-full w-64 translate-y-3 rounded-[20px] bg-white p-3 opacity-0 shadow-xl transition-all duration-300 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
                                    @foreach ($serviceGroups as $group)
                                        <li><a href="{{ route('services.index') }}#{{ $group->slug }}" class="block rounded-xl px-4 py-2.5 font-medium text-dark transition-colors hover:bg-soft hover:text-primary focus-visible:!outline-primary">{{ $group->name }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="hidden items-center gap-7 lg:flex">
                <a href="{{ config('company.phone_url') }}" class="group hidden items-center gap-3 xl:flex">
                    <x-icon name="phone" class="h-8 w-8 text-white/90" stroke-width="1.25" />
                    <span class="leading-tight">
                        <span class="block text-sm">Need help?</span>
                        <span class="block whitespace-nowrap font-heading font-medium transition-colors group-hover:text-accent">{{ config('company.phone') }}</span>
                    </span>
                </a>
                <x-button :href="route('estimator')" class="hover:!bg-white hover:!text-dark xl:min-h-[3.5rem]">Get a Quote <x-icon name="arrow-right" class="btn-arrow" /></x-button>
            </div>

            <div class="flex items-center gap-1 lg:hidden">
                <a href="{{ config('company.phone_url') }}" aria-label="Call {{ config('company.name') }}" class="flex h-11 w-11 items-center justify-center rounded-lg text-white hover:text-accent">
                    <x-icon name="phone" class="h-5 w-5" />
                </a>
                <button type="button" x-ref="toggle" @click="open = ! open" aria-expanded="false" :aria-expanded="open.toString()" aria-controls="mobile-menu"
                        class="-mr-2.5 flex h-11 w-11 items-center justify-center rounded-lg text-white hover:text-accent">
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
         class="pointer-events-auto absolute inset-x-0 top-16 h-[calc(100dvh-4rem)] overflow-y-auto bg-white lg:hidden">
        <div class="container-site flex min-h-full flex-col pb-8 pt-2">
            <ul class="divide-y divide-slate-200">
                @foreach ($menu as [$route, $pattern, $label])
                    <li>
                        <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif @click="open = false"
                           class="flex min-h-[3.5rem] items-center font-heading text-lg font-medium {{ request()->routeIs($pattern) ? 'text-primary' : 'text-dark' }}">{{ $label }}</a>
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
