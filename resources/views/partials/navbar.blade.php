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
                <nav class="hidden md:flex space-x-4 lg:space-x-8 items-center">
                    <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif
                       class="py-2 transition-colors hover:text-blue-600 hover:underline text-sm {{ request()->routeIs('home') ? 'font-semibold text-blue-600 ' : 'font-medium text-gray-700 ' }}">Home</a>
                    <a href="{{ route('services.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('services*') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 ' }}">Services</a>
                    <a href="{{ route('portfolio') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('portfolio*') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 ' }}">Portfolio</a>
                    <a href="{{ route('team') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('team') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 ' }}">Team</a>
                    <a href="{{ route('estimator') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">Estimator</a>
                    <a href="{{ route('blog.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('blog*') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 ' }}">Blog</a>
                    <a href="{{ route('testimonials.index') }}" class="text-sm font-medium transition-colors {{ request()->routeIs('testimonials*') ? 'text-blue-600 font-semibold' : 'text-gray-700 hover:text-blue-600 ' }}">Reviews</a>
                    
                    <a href="{{ route('contact') }}" class="whitespace-nowrap px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-colors shadow-sm">
                        Get a Quote
                    </a>
                </nav>

                <!-- Mobile Controls (Quick Call + Hamburger) -->
                <div class="flex items-center md:hidden gap-2 flex-shrink-0">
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
         class="fixed inset-0 top-16 sm:top-20 bg-slate-950/60 backdrop-blur-sm z-[55] md:hidden">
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
         class="fixed top-16 sm:top-20 left-0 right-0 max-h-[calc(100dvh-4rem)] sm:max-h-[calc(100dvh-5rem)] overflow-y-auto bg-white border-b border-gray-200 shadow-2xl z-[60] md:hidden">
        
        <div class="px-4 pt-3 pb-6 space-y-1.5 sm:px-6">
            
            <!-- Home -->
            <a href="{{ route('home') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base {{ request()->routeIs('home') ? 'font-semibold text-blue-600 ' : 'font-medium text-gray-800 ' }} hover:text-blue-600 hover:bg-blue-50/60 transition-colors">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <span>Home</span>
            </a>

            <!-- Services -->
            <a href="{{ route('services.index') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('services*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <span>Services</span>
            </a>

            <!-- Portfolio -->
            <a href="{{ route('portfolio') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('portfolio*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </div>
                <span>Portfolio</span>
            </a>

            <!-- Team -->
            <a href="{{ route('team') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('team') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <span>Our Team</span>
            </a>

            <!-- Project Estimator -->
            <a href="{{ route('estimator') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-base font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <span>Project Estimator</span>
                </div>
                <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-700 rounded-full">Instant</span>
            </a>

            <!-- Blog -->
            <a href="{{ route('blog.index') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('blog*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                </div>
                <span>Blog &amp; Insights</span>
            </a>

            <!-- Testimonials -->
            <a href="{{ route('testimonials.index') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('testimonials*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
                <span>Client Reviews</span>
            </a>

            <!-- Contact -->
            <a href="{{ route('contact') }}"
               @click="mobileMenuOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-base transition-colors {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-600 font-semibold' : 'font-medium text-gray-800 hover:text-blue-600 hover:bg-blue-50/60 ' }}">
                <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <span>Contact Us</span>
            </a>

            <!-- Direct Contact Card & Primary CTA -->
            <div class="pt-3 border-t border-gray-100 mt-2 space-y-2.5">
                <a href="{{ config('company.phone_url') }}" class="flex items-center justify-center gap-2.5 w-full py-2.5 px-4 rounded-xl text-sm font-semibold bg-gray-100 text-gray-800 hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span>Direct Call: {{ config('company.phone') }}</span>
                </a>

                <a href="{{ route('contact') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center justify-center gap-2 w-full py-3.5 px-4 rounded-xl text-base font-bold bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all">
                    <span>Get a Free Quote</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

        </div>
    </nav>
</div>