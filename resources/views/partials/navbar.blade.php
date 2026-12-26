@php
    // Route, pattern for the current page, label, icon (mobile menu).
    $menu = [
        ['home', 'home', 'Home', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['services.index', 'services*', 'Services', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
        ['portfolio', 'portfolio*', 'Work', 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['team', 'team', 'Team', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['about', 'about', 'About', 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['blog.index', 'blog*', 'Blog', 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
        ['contact', 'contact', 'Contact', 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
    ];
@endphp

<!-- Main Public Navbar Component -->
<div x-data="{ mobileMenuOpen: false }"
     x-effect="document.body.classList.toggle('overflow-hidden', mobileMenuOpen)"
     @keydown.escape.window="mobileMenuOpen = false">

    <header class="fixed w-full top-0 left-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20 gap-2">
                
                <!-- Left: Logo -->
                <div class="flex-shrink-0 flex items-center min-w-0">
                    <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} home"><x-application-logo tagline /></a>
                </div>

                <!-- Center/Right: Desktop Navigation -->
                <nav aria-label="Main" class="hidden lg:flex space-x-6 xl:space-x-8 items-center">
                    @foreach ($menu as [$route, $pattern, $label])
                        <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                           class="py-2 text-sm transition-colors hover:text-blue-600 {{ request()->routeIs($pattern) ? 'font-semibold text-blue-600' : 'font-medium text-gray-700' }}">{{ $label }}</a>
                    @endforeach

                    <a href="{{ route('estimator') }}" class="whitespace-nowrap px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                        Get a Quote
                    </a>
                </nav>

                <!-- Mobile Controls (Quick Call + Hamburger) -->
                <div class="flex items-center lg:hidden gap-2 flex-shrink-0">
                    <!-- Mobile Quick Call Button -->
                    <a href="{{ config('company.phone_url') }}" class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600 border border-blue-100/80 hover:bg-blue-100 transition-colors" aria-label="Call {{ config('company.name') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>

                    <!-- Clean Animated Hamburger Button -->
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :class="mobileMenuOpen ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-600/25' : 'bg-gray-100/90 text-gray-800 border-gray-200/80 hover:bg-gray-200 '"
                            class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border focus:outline-none focus:ring-2 focus:ring-blue-500/40 transition-all duration-200"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="mobile-nav-drawer"
                            aria-label="Toggle navigation menu">
                        <span class="sr-only">Toggle Menu</span>
                        <span class="w-5 h-4 relative flex flex-col justify-between items-center pointer-events-none">
                            <span :class="mobileMenuOpen ? 'translate-y-[7px] rotate-45' : ''"
                                  class="block w-5 h-0.5 bg-current rounded-full transition-all duration-200 origin-center"></span>
                            <span :class="mobileMenuOpen ? 'opacity-0 scale-x-0' : 'opacity-100 scale-x-100'"
                                  class="block w-5 h-0.5 bg-current rounded-full transition-all duration-200"></span>
                            <span :class="mobileMenuOpen ? '-translate-y-[7px] -rotate-45' : ''"
                                  class="block w-5 h-0.5 bg-current rounded-full transition-all duration-200 origin-center"></span>
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </header>

    <!-- Mobile Backdrop Overlay (sibling of header so backdrop-blur on header doesn't trap fixed positioning) -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false"
         class="fixed inset-0 top-16 sm:top-20 bg-slate-950/60 backdrop-blur-sm z-[55] lg:hidden">
    </div>

    <!-- Mobile Menu Dropdown Drawer -->
    <nav id="mobile-nav-drawer"
         x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         aria-label="Mobile Navigation"
         class="fixed top-16 sm:top-20 left-0 right-0 max-h-[calc(100dvh-4rem)] sm:max-h-[calc(100dvh-5rem)] overflow-y-auto bg-white border-b border-gray-200 shadow-2xl z-[60] lg:hidden">
        
        <div class="px-4 pt-3 pb-6 space-y-1.5 sm:px-6">
            
            @foreach ($menu as [$route, $pattern, $label, $icon])
                <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-base transition-colors {{ request()->routeIs($pattern) ? 'bg-blue-50 font-semibold text-blue-600' : 'font-medium text-gray-800 hover:bg-blue-50/60 hover:text-blue-600' }}">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path></svg>
                    </span>
                    {{ $label }}
                </a>
            @endforeach

            <!-- Direct Contact Card & Primary CTA -->
            <div class="pt-3 border-t border-gray-100 mt-2 space-y-2.5">
                <a href="{{ config('company.phone_url') }}" class="flex items-center justify-center gap-2.5 w-full py-2.5 px-4 rounded-xl text-sm font-semibold bg-gray-100 text-gray-800 hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span>Direct Call: {{ config('company.phone') }}</span>
                </a>

                <a href="{{ route('estimator') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center justify-center gap-2 w-full py-3.5 px-4 rounded-xl text-base font-bold bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all">
                    <span>Get a Quote</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

        </div>
    </nav>
</div>
