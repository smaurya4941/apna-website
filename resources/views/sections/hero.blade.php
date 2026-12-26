<section class="relative overflow-hidden pt-24 pb-12 sm:pt-28 sm:pb-16 lg:pt-32 lg:pb-16 lg:min-h-[540px] flex items-center bg-slate-50 transition-colors duration-200">
    <!-- Full-Width Hero Banner Image Background -->
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="{{ asset('images/hero-banner.jpg') }}"
             alt=""
             class="w-full h-full object-cover object-center lg:object-right"
             loading="eager">
        <!-- Mobile Readability Overlay -->
        <div class="absolute inset-0 bg-white/85 backdrop-blur-[2px] lg:hidden"></div>
        <!-- Desktop Left-to-Right Gradient Overlay (keeps text ultra-crisp while showcasing right-side workspace) -->
        <div class="hidden lg:block absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/15"></div>
        <!-- Subtle Bottom Edge Blend -->
        <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white/60 to-transparent"></div>
    </div>

    <!-- Foreground Content Directly Over the Banner -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="max-w-2xl text-center lg:text-left mx-auto lg:mx-0">
            <!-- Trust Badges -->
            <div class="flex flex-wrap justify-center lg:justify-start gap-2 sm:gap-2.5 mb-5 sm:mb-6">
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50/95 text-emerald-700 text-[11px] sm:text-xs font-semibold border border-emerald-200/80 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Fast Delivery
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50/95 text-blue-700 text-[11px] sm:text-xs font-semibold border border-blue-200/80 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> SEO Optimized
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-purple-50/95 text-purple-700 text-[11px] sm:text-xs font-semibold border border-purple-200/80 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> Responsive
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-50/95 text-orange-700 text-[11px] sm:text-xs font-semibold border border-orange-200/80 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Ongoing Support
                </span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold font-manrope text-dark tracking-tight mb-4 sm:mb-5 leading-[1.15]">
                Build Modern <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-secondary to-accent">Websites &amp; Web Applications</span> That Grow Your Business
            </h1>
            
            <p class="text-sm sm:text-base lg:text-lg text-slate-700 mb-7 sm:mb-9 leading-relaxed max-w-xl mx-auto lg:mx-0 font-medium">
                Helping startups, educational institutes, businesses and entrepreneurs build scalable digital solutions with premium design and clean code.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-9 sm:mb-12 justify-center lg:justify-start">
                <a href="{{ route('estimator') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-base px-7 sm:px-8 py-3.5 shadow-blue-600/25 shadow-xl hover:-translate-y-1 transition-all font-bold">Estimate Project Cost</a>
                <a href="{{ route('portfolio') }}" class="w-full sm:w-auto inline-flex items-center justify-center bg-white/95 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all border border-slate-200 text-slate-800 hover:border-blue-600 hover:text-blue-600 rounded-xl text-base px-7 sm:px-8 py-3.5 font-bold">View Our Work</a>
            </div>

            <!-- Key numbers -->
            <dl class="grid grid-cols-3 gap-4 sm:gap-6 pt-6 border-t border-slate-300/70">
                @foreach ([['6+', 'Projects delivered'], ['10+', 'Technologies'], [$serviceGroups->sum(fn ($group) => $group->services->count()), 'Services']] as [$value, $label])
                    <div class="flex flex-col-reverse">
                        <dt class="text-xs sm:text-sm text-slate-600 font-medium mt-1">{{ $label }}</dt>
                        <dd class="text-2xl sm:text-3xl font-bold text-dark">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
