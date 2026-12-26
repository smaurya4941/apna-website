@if ($projects->isNotEmpty())
<section class="py-14 sm:py-20 lg:py-24 bg-white relative transition-colors duration-200 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12 sm:mb-20">
            <span class="text-primary font-semibold tracking-wider uppercase text-xs sm:text-sm flex items-center justify-center gap-2"><div class="w-8 h-0.5 bg-primary"></div> Selected Work <div class="w-8 h-0.5 bg-primary"></div></span>
            <h2 class="mt-2.5 sm:mt-4 text-2xl sm:text-4xl font-bold font-manrope text-dark">Featured Case Studies</h2>
            <p class="mt-3 sm:mt-4 text-slate-600 text-sm sm:text-lg">Deep dives into how we solve complex problems with modern technology.</p>
        </div>

        <div class="space-y-14 sm:space-y-20 lg:space-y-24">
            @foreach ($projects as $project)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="order-2 {{ $loop->even ? 'lg:order-2' : 'lg:order-1' }}">
                    <h3 class="text-2xl sm:text-3xl font-bold font-manrope text-dark mb-3 sm:mb-4">{{ $project->title }}</h3>
                    <div class="space-y-4 sm:space-y-6 mb-6 sm:mb-8 text-sm sm:text-base">
                        @if ($project->problem)
                        <div>
                            <h4 class="text-xs sm:text-sm font-bold text-red-600 uppercase tracking-wider mb-1.5 flex items-center gap-2"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg> The Problem</h4>
                            <p class="text-slate-600">{{ $project->problem }}</p>
                        </div>
                        @endif
                        @if ($project->solution)
                        <div>
                            <h4 class="text-xs sm:text-sm font-bold text-emerald-600 uppercase tracking-wider mb-1.5 flex items-center gap-2"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> The Solution</h4>
                            <p class="text-slate-600">{{ $project->solution }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="mb-6 sm:mb-8">
                        <h4 class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-wider mb-2.5">Tech Stack</h4>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($project->technologies as $technology)
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-md">{{ $technology->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    <a href="{{ route('portfolio.details', $project) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl shadow-md hover:-translate-y-1 transition-transform text-center text-sm">Read Full Case Study<span class="sr-only">: {{ $project->title }}</span></a>
                </div>
                <div class="order-1 {{ $loop->even ? 'lg:order-1' : 'lg:order-2' }}">
                    <div class="rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl bg-slate-100 border border-slate-200">
                        <img src="{{ $project->cover_url }}" loading="lazy" alt="{{ $project->title }}" class="w-full h-[220px] sm:h-[360px] object-cover transform hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
