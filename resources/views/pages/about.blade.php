@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Meet ' . config('company.name') . ', a software team in ' . config('company.address.locality') . '. Read our story, how we work and what you can expect from us.')

@php
    $steps = \App\Models\Service::STANDARD_PROCESS;
    // The ring around each number closes by a quarter with every step.
    $ring = 2 * M_PI * 69;
    $place = config('company.address.locality').', '.config('company.address.country');
    // A saved picture of the area, so no map service follows our visitors. Shown only while the address matches it.
    $map = str_contains(config('company.address.locality'), 'Sector 62') ? 'images/about/map-sector-62-noida.webp' : null;
@endphp

@section('content')
<div class="eyebrow-left">
<x-page-hero title="About Us" image="page-about.webp" />

<section id="our-story" aria-labelledby="our-story-title" class="overflow-hidden py-20 lg:py-[120px]">
    <div class="container-site grid gap-14 xl:grid-cols-[5fr_7fr] xl:gap-8">
        <div data-reveal class="relative mx-auto w-full max-w-[485px] md:min-h-[580px] xl:mx-0">
            <span class="absolute left-10 top-10 hidden h-[520px] w-[calc(100%-5.5rem)] rounded-panel border-2 border-accent md:block" aria-hidden="true"></span>
            <img src="{{ asset('images/about/team.webp') }}" alt="" width="720" height="1000" loading="lazy" decoding="async" class="relative h-[420px] w-full rounded-panel object-cover md:h-[580px] md:w-[calc(100%-4rem)]">
            <img src="{{ asset('images/about/desk.webp') }}" alt="" width="600" height="640" loading="lazy" decoding="async" class="relative mt-6 h-[280px] w-full rounded-panel object-cover md:absolute md:-bottom-5 md:right-0 md:mt-0 md:w-[260px] md:border-[6px] md:border-white xl:-right-[100px]">
        </div>

        <div>
            <x-section-title id="our-story-title" label="More about us" title="We help businesses build better digital systems" />
            <p data-reveal class="mt-5 leading-relaxed">We started by building simple websites, and soon saw the same problems in every industry: slow manual work, tools that do not talk to each other, and systems that cannot keep up with growth. Today we build custom software that supports our clients’ daily work, along with the websites and marketing that bring customers to them.</p>
            <div class="mt-8 xl:pl-[130px]">
                <div data-reveal data-delay="100" class="grid gap-6 md:grid-cols-2">
                    @foreach ([['Security in every build', 'M12 3 5 6v5c0 4.500 3 8.200 7 10 4-1.800 7-5.500 7-10V6zm-3 9 2 2 4-4'], ['Built for the growth you expect', 'M4 20h16M7 16v-4M12 16V8M17 16V4']] as [$title, $path])
                        <div class="flex items-center gap-5">
                            <span class="icon-box !rounded-full"><svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"></path></svg></span>
                            <h3 class="max-w-[10rem] text-lg font-medium leading-[1.55] text-dark">{{ $title }}</h3>
                        </div>
                    @endforeach
                </div>
                <div data-reveal data-delay="200" class="mt-9 flex flex-col items-start gap-7 md:flex-row md:items-center">
                    @if ($members->isNotEmpty())
                        <p class="w-[132px] shrink-0 rounded-[15px] border border-slate-200 bg-white px-4 pb-5 pt-3 text-center leading-snug shadow-[0_13px_25px_rgba(11,31,58,0.07)]">
                            <strong data-count class="block font-heading text-4xl font-bold leading-[1.35] text-primary">{{ $members->count() }}</strong> People leading your project
                        </p>
                    @endif
                    <ul class="space-y-2.5 text-dark">
                        @foreach (['You always know how the project is going', 'You know exactly what you are paying for', 'Pages and screens that load quickly', 'We stay available after launch'] as $point)
                            <li class="relative pl-4 before:absolute before:left-0 before:top-[0.6em] before:h-1.5 before:w-1.5 before:rounded-full before:bg-accent">{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
                <div data-reveal data-delay="300" class="mt-10 flex flex-col items-start gap-6 md:flex-row md:items-center md:gap-8">
                    <x-button :href="route('portfolio')">See Our Work <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                    <a href="{{ config('company.phone_url') }}" class="group flex items-center gap-3 text-dark">
                        <x-icon name="phone" class="h-9 w-9 text-primary" stroke-width="1.25" />
                        <span class="leading-tight"><span class="block text-ink">Need help?</span><span class="mt-1 block font-heading font-medium transition-colors group-hover:text-primary">{{ config('company.phone') }}</span></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="numbers" aria-label="{{ config('company.name') }} in numbers" class="bg-navy-lines py-16 text-white lg:py-[100px]">
    <dl class="container-site grid gap-x-6 gap-y-12 text-center sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['Projects in our portfolio', $projectCount, '+'], ['Services under one roof', $serviceCount, '+'], ['Industries in our project work', $industryCount, ''], ['Technologies in our projects', $technologyCount, '']] as [$label, $number, $plus])
            <div data-reveal data-delay="{{ $loop->index * 120 }}" class="flex flex-col-reverse">
                <dt class="mt-3 font-heading text-lg">{{ $label }}</dt>
                <dd class="font-heading text-5xl font-medium"><span data-count>{{ $number }}</span>{{ $plus }}</dd>
            </div>
        @endforeach
    </dl>
</section>

<section id="how-we-work" aria-labelledby="how-we-work-title" class="py-20 lg:py-[110px]">
    <div class="container-site">
        <x-section-title id="how-we-work-title" label="Working process" title="Get your project done in 4 easy steps" center class="mx-auto max-w-2xl" />
        <ol class="mt-14 grid gap-x-6 gap-y-14 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($steps as $step)
                <li data-reveal data-delay="{{ $loop->index * 150 }}" class="group relative text-center">
                    @unless ($loop->last)
                        <svg class="absolute -right-[52px] top-[61px] hidden h-[18px] w-20 text-slate-400 xl:block" viewBox="0 0 80 18" fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 9h77m-8-8 8 8-8 8" /></svg>
                    @endunless
                    <span class="relative inline-flex h-[140px] w-[140px] items-center justify-center" aria-hidden="true">
                        <svg class="absolute inset-0 text-accent" viewBox="0 0 140 140" fill="none"><circle cx="70" cy="70" r="69" stroke="currentColor" stroke-width="2" stroke-dasharray="{{ round($ring * $loop->iteration / 4, 1) }} {{ round($ring, 1) }}" transform="rotate(-90 70 70)" /></svg>
                        <span class="flex h-[120px] w-[120px] items-center justify-center rounded-full bg-soft font-heading text-4xl text-dark transition-colors duration-300 group-hover:bg-dark group-hover:text-white">0{{ $loop->iteration }}</span>
                    </span>
                    <h3 class="mt-5 text-lg font-medium text-dark">{{ $step['title'] }}</h3>
                    <p class="mx-auto mt-3 max-w-[17.500rem] leading-relaxed">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- A round badge in the place of a video button. Change the link when there is a company video. --}}
<section aria-label="Our work" class="on-primary relative isolate flex h-[420px] items-center justify-center overflow-hidden bg-dark lg:h-[660px]">
    <img src="{{ asset('images/about/office.webp') }}" alt="" width="1800" height="760" loading="lazy" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-dark/40"></div>
    <a href="{{ route('portfolio') }}" aria-label="See our work" class="group relative flex h-[150px] w-[150px] items-center justify-center rounded-full border border-white/20 bg-dark/60 text-white backdrop-blur-md transition-colors duration-300 hover:bg-primary">
        <svg class="absolute inset-0 motion-safe:animate-[spin_16s_linear_infinite]" viewBox="0 0 150 150" aria-hidden="true">
            <defs><path id="badge-circle" d="M75 75m-55 0a55 55 0 1 1 110 0a55 55 0 1 1-110 0" /></defs>
            <text fill="currentColor" class="font-heading" font-size="15" font-weight="500"><textPath href="#badge-circle" textLength="338">SEE OUR WORK • REAL PROJECTS •</textPath></text>
        </svg>
        <x-icon name="arrow-right" class="h-8 w-8 transition-transform duration-300 group-hover:-rotate-45" />
    </a>
</section>

<section id="principles" aria-labelledby="principles-title" class="py-20 lg:py-[120px]">
    <div class="container-site grid items-center gap-14 xl:grid-cols-[7fr_5fr] xl:gap-10">
        <div>
            <x-section-title id="principles-title" label="What you can expect" title="Reliable, modern software that grows with your business" />
            <p data-reveal class="mt-5 leading-relaxed">Our mission is to help organizations move their operations to reliable, modern software. Our vision is digital solutions that grow with our clients and make a measurable difference to their business.</p>
            <ul data-reveal data-delay="100" class="mt-7 grid gap-x-8 gap-y-4 text-dark md:grid-cols-2">
                @foreach (['Clear progress and clear costs from start to finish', 'Secure development practices that protect your data', 'Quick on phones as well as on office computers', 'Fixes and improvements after launch'] as $point)
                    <li class="flex items-start gap-3 leading-relaxed">
                        <svg class="mt-[0.45em] h-3 w-3 shrink-0 text-accent" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m1.500 1.500 2.500 2.500m6.500-2.500L8 4M1.500 10.500 4 8m6.500 2.500L8 8" /></svg>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
            <p data-reveal data-delay="200" class="mt-10"><x-button :href="route('services.index')">More Services <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
        </div>
        <img data-reveal src="{{ asset('images/about/expect.webp') }}" alt="" width="800" height="860" loading="lazy" decoding="async" class="mx-auto aspect-square w-full max-w-[560px] rounded-panel object-cover xl:aspect-[475/500]">
    </div>
</section>

@include('sections.cta')
@include('sections.team')

<section id="contact" aria-labelledby="contact-title" class="relative isolate bg-soft py-20 lg:py-[120px]">
    <div class="bg-dots absolute left-0 top-0 -z-10 h-3/5 w-full xl:w-3/5" aria-hidden="true"></div>
    <div class="container-site grid gap-14 xl:grid-cols-[7fr_5fr] xl:gap-10">
        <div>
            <x-section-title id="contact-title" label="Free consultation" title="Book a free consultation" />
            <p data-reveal class="mt-5 max-w-xl leading-relaxed">Tell us what slows your team down. We will suggest what to build first, and the first conversation is free.</p>
            <dl class="mt-9 grid gap-x-6 gap-y-9 md:grid-cols-2">
                @foreach ([['pin', 'Location', $place, null], ['phone', 'Phone', config('company.phone'), config('company.phone_url')], ['mail', 'Email', config('company.email'), config('company.email_url')]] as [$icon, $label, $text, $url])
                    <div data-reveal class="relative min-h-[60px] pl-20">
                        <dt class="font-heading text-xl font-medium text-dark"><span class="absolute left-0 top-0 flex h-[60px] w-[60px] items-center justify-center rounded-full bg-white text-primary"><x-icon :name="$icon" class="h-6 w-6" /></span>{{ $label }}</dt>
                        <dd class="mt-1.5 text-lg [overflow-wrap:anywhere]">@if ($url)<a href="{{ $url }}" class="transition-colors hover:text-primary">{{ $text }}</a>@else{{ $text }}@endif</dd>
                    </div>
                @endforeach
                <div data-reveal class="relative min-h-[60px] pl-20">
                    <dt class="font-heading text-xl font-medium text-dark"><span class="absolute left-0 top-0 flex h-[60px] w-[60px] items-center justify-center rounded-full bg-white text-primary"><x-social-icon network="website" class="h-6 w-6" /></span>Social</dt>
                    <dd class="mt-2"><x-social-links circle="h-10 w-10 border-slate-300 text-dark" class="gap-1.5" /></dd>
                </div>
            </dl>
            @if ($map)
                <div data-reveal class="relative mt-12 overflow-hidden rounded-panel border-[5px] border-white">
                    <img src="{{ asset($map) }}" alt="Map of {{ $place }}" width="1000" height="390" loading="lazy" decoding="async" class="h-[250px] w-full object-cover">
                    <span class="absolute left-1/2 top-1/2 flex h-11 w-11 -translate-x-1/2 -translate-y-full items-center justify-center rounded-full bg-dark text-accent shadow-lg" aria-hidden="true"><x-icon name="pin" class="h-6 w-6" /></span>
                    <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($place) }}" target="_blank" rel="noopener noreferrer" class="absolute left-3 top-3 rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary shadow hover:text-dark">Open in Maps</a>
                    <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="absolute bottom-0 right-0 rounded-tl-lg bg-white/90 px-2 py-0.5 text-xs text-ink hover:underline">© OpenStreetMap contributors</a>
                </div>
            @endif
        </div>
        <div data-reveal class="self-start rounded-panel bg-white px-5 pb-12 pt-10 sm:px-10">
            <h3 class="mb-6 text-2xl font-medium text-dark">Send us a message</h3>
            @include('partials.enquiry-form')
        </div>
    </div>
</section>
</div>
@endsection
