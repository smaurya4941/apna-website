@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'Explore services from ' . config('company.name') . ': websites, mobile apps, desktop and custom software, SEO and digital marketing.')

@php
    // The last panel fills the rest of the last row, for 1, 2, 3 and 4 columns. Full class names, so Tailwind finds them.
    $count = $categories->sum(fn ($category) => $category->services->count());
    $fill = implode(' ', [
        [0 => 'sm:col-span-2', 1 => 'sm:col-span-1'][$count % 2],
        [0 => 'lg:col-span-3', 1 => 'lg:col-span-2', 2 => 'lg:col-span-1'][$count % 3],
        [0 => 'xl:col-span-4', 1 => 'xl:col-span-3', 2 => 'xl:col-span-2', 3 => 'xl:col-span-1'][$count % 4],
    ]);
    $areas = collect(\App\Models\Technology::AREAS);
@endphp

@section('content')
<div class="eyebrow-left">
<x-page-hero title="Software and marketing services" image="page-services.webp" current="Services" />

<section id="all-services" aria-labelledby="all-services-title" class="py-20 lg:py-[120px]">
    <div class="container-site">
        <h2 id="all-services-title" class="sr-only">All services</h2>
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($categories as $category)
                @foreach ($category->services as $service)
                    {{-- The menu and footer link to the first card of each group. --}}
                    <li data-reveal data-delay="{{ ($loop->index % 4) * 100 }}" @if ($loop->first) id="{{ $category->slug }}" @endif class="scroll-mt-32">
                        <a href="{{ route('services.show', $service) }}" class="group flex h-full flex-col rounded-panel bg-soft p-[30px] transition-colors duration-300 hover:bg-dark">
                            <span class="mb-6 flex h-[60px] w-[60px] items-center justify-center rounded-[20px] bg-white text-dark transition-colors duration-300 group-hover:text-primary">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
                            </span>
                            <span class="mb-1.5 text-sm font-medium text-primary transition-colors duration-300 group-hover:text-accent">{{ $category->name }}</span>
                            <h3 class="text-xl font-medium leading-[1.5] text-dark transition-colors duration-300 group-hover:text-white">{{ $service->title }}</h3>
                            <span class="mb-7 mt-3 line-clamp-4 leading-relaxed transition-colors duration-300 group-hover:text-white/75">{{ $service->summary }}</span>
                            <span class="mt-auto flex h-10 w-10 items-center justify-center rounded-[10px] bg-white text-dark transition-colors duration-300 group-hover:bg-accent" aria-hidden="true"><x-icon name="arrow-right" class="h-4 w-4 -rotate-45" /></span>
                        </a>
                    </li>
                @endforeach
            @endforeach
            <li data-reveal class="{{ $fill }}">
                <div class="on-primary flex h-full flex-col items-start justify-center rounded-panel bg-navy-lines p-[30px] text-white xl:px-14">
                    <h3 class="text-2xl font-medium lg:text-3xl">Not sure what you need?</h3>
                    <p class="mb-7 mt-3 max-w-xl leading-relaxed">Describe the problem in your own words. We will suggest a suitable approach, and the first conversation is free.</p>
                    <x-button :href="route('contact')" variant="inverse">Talk to Us <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                </div>
            </li>
        </ul>
    </div>
</section>

<section id="technologies" aria-labelledby="technologies-title" class="bg-soft py-20 lg:py-[115px]">
    <div class="container-site">
        <x-section-title id="technologies-title" label="Technologies" title="The technologies behind our work" center class="mx-auto max-w-3xl" />
        <div class="mt-12 grid gap-6 lg:mt-14 {{ $technologies->isNotEmpty() ? 'xl:grid-cols-3' : 'xl:grid-cols-2' }}">
            <div class="flex flex-col gap-6">
                @foreach ($areas->take(3) as $area => $tools)
                    <x-card.technology :$area :$tools />
                @endforeach
            </div>
            @if ($technologies->isNotEmpty())
                <div data-reveal data-delay="150" class="flex flex-col rounded-panel bg-white p-7 max-xl:order-first sm:p-10">
                    <p><strong class="block font-heading text-5xl font-medium text-dark"><span data-count>{{ $technologies->count() }}</span></strong>
                        <span class="mt-2 block font-heading font-medium text-primary">Technologies used in our projects</span></p>
                    <ul class="mt-7 flex flex-1 flex-col justify-between divide-y divide-slate-200">
                        @foreach ($technologies as $technology)
                            <li class="flex items-center gap-3 py-3">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-dark"><x-icon name="check" class="h-3 w-3" /></span>
                                <span class="font-heading text-lg font-medium text-dark">{{ $technology->name }}</span>
                                <span class="ml-auto text-sm">{{ $technology->projects_count }} {{ Str::plural('project', $technology->projects_count) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flex flex-col gap-6">
                @foreach ($areas->skip(3) as $area => $tools)
                    <x-card.technology :$area :$tools :dark="$loop->first" />
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('sections.projects', ['contained' => true])
</div>
@endsection
