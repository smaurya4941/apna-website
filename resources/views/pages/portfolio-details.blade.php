@extends('layouts.app')

@section('title', $project->meta_title ?? $project->title . ' | Case Study')
@section('meta_description', $project->meta_description ?? $project->title . ' case study by ' . config('company.name') . '. ' . $project->summary)

@section('content')
<!-- Hero Section -->
<section class="relative bg-slate-900 text-white pt-28 pb-16 sm:pt-32 sm:pb-20 lg:pt-44 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-20">
        <img src="{{ $project->cover_url }}" alt="" class="w-full h-full object-cover">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/90 to-slate-900/80 z-10"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="max-w-4xl">
            <a href="{{ route('portfolio') }}" class="inline-flex items-center text-blue-400 hover:text-white transition-colors mb-8 font-medium">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Portfolio
            </a>
            
            @if ($project->industry)
            <div class="flex items-center gap-3 mb-6">
                <span class="bg-blue-500/20 text-blue-300 border border-blue-400/30 px-3 py-1 rounded-full text-sm font-bold uppercase tracking-wider">
                    {{ $project->industry->name }}
                </span>
            </div>
            @endif

            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold font-manrope leading-tight mb-6">
                {{ $project->title }}
            </h1>
            
            <p class="max-w-3xl text-lg text-slate-300 sm:text-xl">{{ $project->summary }}</p>

            <div class="flex flex-wrap gap-6 text-slate-300 mt-8">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    <span><strong>Tech:</strong> {{ $project->technologies->pluck('name')->join(', ') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 sm:py-20 bg-slate-50 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">
            
            <!-- Left Column: Story -->
            <div class="lg:col-span-8">
                
                @if ($project->problem)
                <!-- Business Problem -->
                <div class="mb-12 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl font-bold font-manrope text-slate-800 mb-6 flex items-center gap-3">
                        <svg class="w-8 h-8 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        The Business Problem
                    </h2>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-100 transition-colors">
                        {{ $project->problem }}
                    </p>
                </div>
                @endif

                @if ($project->solution || $project->features)
                <!-- The Solution -->
                <div class="mb-12 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl font-bold font-manrope text-slate-800 mb-6 flex items-center gap-3">
                        <svg class="w-8 h-8 text-primary shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                        The Solution
                    </h2>
                    @if ($project->solution)
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed mb-8">
                        {{ $project->solution }}
                    </p>
                    @endif

                    @if ($project->features)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden transition-colors">
                        <div class="bg-slate-800 px-6 sm:px-8 py-4">
                            <h3 class="text-white font-bold text-lg">Features Implemented</h3>
                        </div>
                        <div class="p-6 sm:p-8">
                            <ul class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($project->features as $feature)
                                <li class="flex items-start gap-3">
                                    <svg class="w-6 h-6 text-primary shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <div>
                                        <strong class="block text-slate-800">{{ $feature['title'] }}</strong>
                                        <span class="text-sm text-slate-600">{{ $feature['text'] ?? '' }}</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                @if ($project->images->isNotEmpty())
                <div class="mb-12 sm:mb-16">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 mb-8">Screenshots</h2>
                    <div class="grid gap-8 md:grid-cols-2">
                        @foreach ($project->images as $image)
                            <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" loading="lazy" class="w-full rounded-xl border border-slate-200 shadow-lg">
                        @endforeach
                    </div>
                </div>
                @endif

                @if (! $project->problem && ! $project->solution)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h2 class="mb-3 text-2xl font-bold text-slate-800">About this project</h2>
                    <p class="text-lg leading-relaxed text-slate-600">{{ $project->summary }}</p>
                    <a href="{{ route('contact') }}" class="mt-6 inline-flex font-semibold text-primary hover:underline">Ask us about this project</a>
                </div>
                @endif

            </div>

            <!-- Right Column: Sidebar -->
            <div class="lg:col-span-4 space-y-8">
                
                @if ($project->client_name || $project->completed_on || $project->live_url)
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
                    <h3 class="mb-4 text-2xl font-bold text-slate-800">Project Details</h3>
                    <dl class="space-y-3 text-slate-600">
                        @if ($project->client_name)
                            <div><dt class="text-sm font-semibold text-slate-800">Client</dt><dd>{{ $project->client_name }}</dd></div>
                        @endif
                        @if ($project->completed_on)
                            <div><dt class="text-sm font-semibold text-slate-800">Completed</dt><dd>{{ $project->completed_on->format('F Y') }}</dd></div>
                        @endif
                    </dl>
                    @if ($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex font-semibold text-primary hover:underline">Visit the live website</a>
                    @endif
                </div>
                @endif

                <!-- Technology Stack -->
                <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-100 transition-colors">
                    <h3 class="text-2xl font-bold font-manrope text-slate-800 mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        Technology Stack
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($project->technologies as $technology)
                            <span class="rounded-md bg-slate-100 px-3 py-1 text-sm font-bold text-slate-800">{{ $technology->name }}</span>
                        @endforeach
                    </div>
                </div>

                @if ($project->results)
                <div class="bg-primary text-white p-6 sm:p-8 rounded-2xl shadow-lg">
                    <h3 class="text-2xl font-bold font-manrope mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Outcome
                    </h3>
                    <ul class="space-y-4 text-base">
                        @foreach($project->results as $result)
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-green-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ $result }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>
        </div>
    </div>
</section>

<!-- Related Projects -->
<section class="py-16 sm:py-20 bg-white border-t border-slate-100 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold font-manrope text-slate-800 mb-10 sm:mb-12">Related Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($relatedProjects as $related)
            <a href="{{ route('portfolio.details', $related) }}" class="group block bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-48 overflow-hidden">
                    <img src="{{ $related->cover_url }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <span class="text-xs font-bold text-primary uppercase tracking-wider block mb-2">{{ $related->industry?->name }}</span>
                    <h3 class="text-xl font-bold text-slate-800 group-hover:text-primary transition-colors">{{ $related->title }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 sm:py-24 bg-primary text-white text-center">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl sm:text-4xl font-bold font-manrope mb-6">Interested in a similar solution?</h2>
        <p class="text-lg sm:text-xl text-blue-100 mb-10">Let's discuss how we can engineer a custom system for your operations.</p>
        <a href="{{ route('contact') }}" class="inline-block bg-white text-primary font-bold py-4 px-10 rounded-full hover:bg-slate-100 transition-colors shadow-lg text-lg">
            Get Free Consultation
        </a>
    </div>
</section>

@endsection