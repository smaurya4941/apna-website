@extends('layouts.app')

@section('title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? $service->summary)

@php $quoteUrl = route('contact', ['service' => $service->slug]); @endphp

@section('content')
<div class="bg-slate-50 pb-14 pt-24 sm:pb-20 sm:pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-8">
            <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <li><a href="{{ route('home') }}" class="hover:text-primary">Home</a></li>
                <li aria-hidden="true">/</li>
                <li><a href="{{ route('services.index') }}" class="hover:text-primary">Services</a></li>
                <li aria-hidden="true">/</li>
                <li class="font-semibold text-slate-800" aria-current="page">{{ $service->title }}</li>
            </ol>
        </nav>

        <div class="grid items-center gap-10 lg:grid-cols-5 lg:gap-16">
            <div class="{{ $service->benefits ? 'lg:col-span-3' : 'lg:col-span-5' }}">
                <a href="{{ route('services.index') }}#{{ $service->category->slug }}" class="mb-4 inline-block text-sm font-semibold uppercase tracking-wider text-primary hover:underline">{{ $service->category->name }}</a>
                <h1 class="text-3xl font-extrabold leading-tight text-dark sm:text-4xl lg:text-5xl">{{ $service->headline ?? $service->title }}</h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">{{ $service->intro ?? $service->summary }}</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $quoteUrl }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-3 font-semibold text-white shadow-sm transition-colors hover:bg-blue-700">Get a Quote</a>
                    <a href="{{ $projects->isNotEmpty() ? '#related-work' : route('portfolio') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-8 py-3 font-semibold text-dark transition-colors hover:border-primary hover:text-primary">See Our Work</a>
                </div>
            </div>

            @if ($service->benefits)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:col-span-2">
                    @if ($service->icon)
                        <span class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon !!}</svg>
                        </span>
                    @endif
                    <h2 class="text-lg font-bold text-dark">Key benefits</h2>
                    <ul class="mt-4 space-y-3 text-slate-700">
                        @foreach ($service->benefits as $benefit)
                            <li class="flex gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ $benefit }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

@if ($service->features || $service->body)
<section class="bg-white py-14 sm:py-20" aria-labelledby="what-we-do">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="what-we-do" class="text-2xl font-bold text-dark sm:text-3xl">What we do</h2>
        @if ($service->features)
            <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->features as $feature)
                    <li class="rounded-2xl border border-slate-200 p-6">
                        <h3 class="text-lg font-bold text-dark">{{ $feature['title'] }}</h3>
                        @if ($feature['text'] ?? null)
                            <p class="mt-2 leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        @if ($service->body)
            <div class="mt-8 max-w-3xl text-lg leading-relaxed text-slate-700">{!! nl2br(e($service->body)) !!}</div>
        @endif
    </div>
</section>
@endif

<section class="bg-slate-50 py-14 sm:py-20" aria-labelledby="how-we-work">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 id="how-we-work" class="text-2xl font-bold text-dark sm:text-3xl">How we work</h2>
        <ol class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($service->processSteps() as $step)
                <li>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-primary font-bold text-white" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="mt-4 text-lg font-bold text-dark">{{ $step['title'] }}</h3>
                    @if ($step['text'] ?? null)
                        <p class="mt-2 leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>

@if ($projects->isNotEmpty())
<section id="related-work" class="scroll-mt-16 bg-white py-14 sm:scroll-mt-20 sm:py-20" aria-labelledby="related-work-title">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="related-work-title" class="text-2xl font-bold text-dark sm:text-3xl">Related work</h2>
            <a href="{{ route('portfolio') }}" class="font-semibold text-primary hover:underline">See all projects</a>
        </div>
        <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <li><x-card.project :$project /></li>
            @endforeach
        </ul>
    </div>
</section>
@endif

@if ($faqs->isNotEmpty())
<section class="border-t border-slate-200 bg-white py-14 sm:py-20" aria-labelledby="faq">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h2 id="faq" class="text-2xl font-bold text-dark sm:text-3xl">Frequently asked questions</h2>
        <div class="mt-8 space-y-3">
            @foreach ($faqs as $faq)
                <details class="group rounded-xl border border-slate-200 bg-white">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-xl px-5 py-4 font-semibold text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary [&::-webkit-details-marker]:hidden">
                        {{ $faq->question }}
                        <svg class="h-5 w-5 shrink-0 text-primary transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </summary>
                    <p class="px-5 pb-5 leading-relaxed text-slate-600">{!! nl2br(e($faq->answer)) !!}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($relatedServices->isNotEmpty())
<section class="bg-slate-50 py-14 sm:py-20" aria-labelledby="related-services">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="related-services" class="text-2xl font-bold text-dark sm:text-3xl">Related services</h2>
            <a href="{{ route('services.index') }}" class="font-semibold text-primary hover:underline">See all services</a>
        </div>
        <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($relatedServices as $related)
                <li><x-card.service :service="$related" /></li>
            @endforeach
        </ul>
    </div>
</section>
@endif

<section class="bg-primary py-16 text-center text-white sm:py-20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold sm:text-4xl">Tell us what you need</h2>
        <p class="mt-4 text-lg text-blue-100">Share your goals and we will suggest a clear next step for your project.</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ $quoteUrl }}" class="inline-flex items-center justify-center rounded-full bg-white px-8 py-3.5 font-bold text-primary transition-colors hover:bg-slate-100">Get a Quote</a>
            @if ($service->hasEstimate())
                <a href="{{ route('estimator') }}" class="inline-flex items-center justify-center rounded-full border border-white/60 px-8 py-3.5 font-semibold text-white transition-colors hover:bg-white/10">Estimate the Cost</a>
            @else
                <a href="{{ config('company.whatsapp_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-full border border-white/60 px-8 py-3.5 font-semibold text-white transition-colors hover:bg-white/10">Chat on WhatsApp</a>
            @endif
        </div>
    </div>
</section>
@endsection
