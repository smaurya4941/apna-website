@extends('layouts.app')

@section('title', 'Page Not Found')
@section('meta_description', 'This page does not exist or has moved.')
@section('robots', 'noindex, follow')

@section('content')
<x-page-hero title="Page Not Found" image="page-404.webp" current="404" heading="p" />

<section aria-labelledby="not-found-title" class="py-20 text-center lg:py-[120px]">
    <div class="container-site">
        {{-- "404" with a magnifying glass as the zero. Decoration only. --}}
        <svg viewBox="0 0 640 250" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="mx-auto w-full max-w-[640px]">
            <g class="stroke-dark" stroke-width="34"><path d="M130 27 27 160h150M130 95v128" /><path d="M566 27 463 160h150M566 95v128" /></g>
            <circle cx="312" cy="112" r="82" class="fill-primary-soft stroke-accent" stroke-width="30" />
            <path d="m376 180 42 42" class="stroke-accent" stroke-width="34" />
            <path d="M262 106a52 52 0 0 1 36-42" class="stroke-white" stroke-width="12" />
        </svg>
        <h1 id="not-found-title" class="title-lg mt-10 lg:mt-14">We could not find that page</h1>
        <p class="mx-auto mt-5 max-w-[32rem] leading-relaxed">The address may be mistyped, or the page may have moved. These links should help you get back on track.</p>
        <div class="mt-9 flex flex-col justify-center gap-4 sm:flex-row">
            <x-button :href="route('home')">Back to Home <x-icon name="arrow-right" class="btn-arrow" /></x-button>
            <x-button :href="route('contact')" variant="secondary">Tell Us What You Need</x-button>
        </div>
    </div>
</section>

<section id="popular-pages" aria-labelledby="popular-pages-title" class="eyebrow-left shell mb-20 rounded-panel bg-soft py-16 lg:mb-[120px] lg:py-[100px]">
    <div class="container-site">
        <x-section-title id="popular-pages-title" label="Keep looking" title="Popular pages" center />
        <ul class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['services.index', 'Services', 'Websites, apps, custom software, SEO and marketing.'],
                ['portfolio', 'Work', 'Projects we have planned and built.'],
                ['estimator', 'Cost estimator', 'A rough price and timeline in a few steps.'],
                ['blog.index', 'Blog', 'Practical articles on software and SEO.'],
            ] as [$route, $label, $text])
                <li data-reveal data-delay="{{ $loop->index * 120 }}">
                    <a href="{{ route($route) }}" class="group flex h-full flex-col rounded-panel bg-white p-[30px] transition-colors duration-300 hover:bg-dark hover:text-white">
                        <h3 class="text-xl font-medium text-dark transition-colors duration-300 group-hover:text-white">{{ $label }}</h3>
                        <span class="mt-3 flex-1 leading-relaxed">{{ $text }}</span>
                        <x-icon name="arrow-right" class="mt-6 h-6 w-6 text-primary transition duration-300 group-hover:-rotate-45 group-hover:text-accent" />
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
