@extends('layouts.app')

@section('title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? $service->summary)
@section('share_image', $service->og_image ?? '')

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::service($service)" />
@endpush

@php $quoteUrl = route('contact', ['service' => $service->slug]); @endphp

@section('content')
<div class="eyebrow-left">
<x-page-hero :title="$service->title" image="page-services.webp"
    :crumbs="['Home' => route('home'), 'Services' => route('services.index')]" />

<div class="container-site py-20 lg:py-[120px]">
    <section id="overview" aria-label="Overview">
        <img src="{{ asset($service->picture()) }}" alt="" width="1400" height="607" decoding="async" class="aspect-[4/3] w-full rounded-panel object-cover sm:aspect-[1216/527]">
        @if ($service->headline)
            <h2 class="mt-[30px] text-balance text-2xl font-medium leading-[1.35] text-dark md:text-4xl md:leading-[1.39]">{{ $service->headline }}</h2>
        @endif
        <p class="mt-5 max-w-5xl text-lg leading-relaxed">{{ $service->intro ?? $service->summary }}</p>
        @if ($service->body)
            <div class="mt-5 max-w-5xl text-lg leading-relaxed">{!! nl2br(e($service->body)) !!}</div>
        @endif
        @if ($service->benefits)
            <ul aria-label="Key benefits" class="mt-7 grid gap-x-8 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->benefits as $benefit)
                    <li class="flex items-start gap-3 font-medium leading-relaxed text-dark">
                        <svg class="mt-[0.45em] h-3 w-3 shrink-0 text-accent" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m1.5 1.5 2.5 2.5m6.5-2.5L8 4M1.5 10.5 4 8m6.5 2.5L8 8" /></svg>
                        {{ $benefit }}
                    </li>
                @endforeach
            </ul>
        @endif
        <div class="mt-9 flex flex-col gap-3 sm:flex-row">
            <x-button :href="$quoteUrl">Get a Quote <x-icon name="arrow-right" class="btn-arrow" /></x-button>
            @if ($service->hasEstimate())
                <x-button :href="route('estimator', ['service' => $service->slug])" variant="secondary">Estimate the Cost</x-button>
            @else
                <x-button :href="config('company.whatsapp_url')" variant="secondary" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</x-button>
            @endif
        </div>
        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-6">
            @foreach ($service->gallery() as $photo)
                <img data-reveal data-delay="{{ $loop->index * 120 }}" src="{{ asset($photo) }}" alt="" width="1200" height="1005" loading="lazy" decoding="async" class="aspect-[392/313] w-full rounded-panel object-cover max-sm:first:col-span-2">
            @endforeach
        </div>
    </section>

    <dl aria-label="{{ config('company.name') }} in numbers" class="mt-14 grid grid-cols-2 gap-x-6 gap-y-10 border-t border-slate-200 pt-12 lg:grid-cols-4">
        @foreach ([['Projects in our portfolio', $projectCount, '+'], ['Services under one roof', $serviceCount, '+'], ['Industries in our project work', $industryCount, ''], ['Technologies in our projects', $technologyCount, '']] as [$label, $number, $plus])
            <div class="flex flex-col-reverse justify-end lg:border-slate-200 lg:[&:not(:first-child)]:border-l lg:[&:not(:first-child)]:pl-10">
                <dt class="mt-2 leading-snug">{{ $label }}</dt>
                <dd class="font-heading text-4xl font-medium text-dark md:text-5xl"><span data-count>{{ $number }}</span>{{ $plus }}</dd>
            </div>
        @endforeach
    </dl>

    @if ($service->features)
        <section id="what-we-do" aria-labelledby="what-we-do-title" class="mt-20 lg:mt-[100px]">
            <x-section-title id="what-we-do-title" label="Key features" title="What we do" />
            <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->features as $feature)
                    <li data-reveal data-delay="{{ ($loop->index % 3) * 100 }}" class="rounded-panel bg-soft p-[30px]">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-accent text-dark"><x-icon name="check" class="h-5 w-5" /></span>
                        <h3 class="mt-5 text-xl font-medium leading-snug text-dark">{{ $feature['title'] }}</h3>
                        @if ($feature['text'] ?? null)
                            <p class="mt-3 leading-relaxed">{{ $feature['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <x-work-badge :href="$projects->isNotEmpty() ? '#related-work' : route('portfolio')" data-reveal class="mt-12 h-[320px] rounded-panel sm:h-[420px] lg:h-[527px]" />

    <section id="how-we-work" aria-labelledby="how-we-work-title" class="mt-20 lg:mt-[100px]">
        <x-section-title id="how-we-work-title" label="Working process" title="How we work" />
        <div class="mt-10"><x-steps :steps="$service->processSteps()" /></div>
    </section>

    @if ($projects->isNotEmpty())
        <section id="related-work" aria-labelledby="related-work-title" class="mt-20 lg:mt-[100px]">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-title id="related-work-title" label="Our projects" title="Related work" />
                <p><x-button :href="route('portfolio')">All Projects <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
            </div>
            <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <li data-reveal data-delay="{{ $loop->index * 100 }}" class="md:max-lg:last:odd:col-span-2"><x-card.project-slide :$project titled /></li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section id="faq" aria-labelledby="faq-title" class="mt-20 grid gap-10 lg:mt-[100px] xl:grid-cols-2 xl:gap-6">
            <div>
                <x-section-title id="faq-title" label="Good to know" title="Frequently asked questions" class="max-w-lg" />
                <p data-reveal class="mt-8"><x-button :href="$quoteUrl">Ask a Question <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
            </div>
            <div data-reveal><x-faq-list :$faqs /></div>
        </section>
    @endif
</div>

@if ($relatedServices->isNotEmpty())
    <section id="related-services" aria-labelledby="related-services-title" class="bg-soft py-20 lg:py-[110px]">
        <div class="container-site">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <x-section-title id="related-services-title" label="Our services" title="Related services" />
                <p><x-button :href="route('services.index')">All Services <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
            </div>
            <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedServices as $related)
                    <li data-reveal data-delay="{{ $loop->index * 100 }}" class="md:max-lg:last:odd:col-span-2"><x-card.service :service="$related" /></li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
</div>
@endsection
