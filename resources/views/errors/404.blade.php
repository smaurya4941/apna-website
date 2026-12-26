@extends('layouts.app')

@section('title', 'Page Not Found')
@section('meta_description', 'This page does not exist or has moved.')
@section('robots', 'noindex, follow')

@section('content')
<x-page-header title="We could not find that page" intro="The address may be mistyped, or the page may have moved. These links should help you get back on track.">
    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <x-button :href="route('home')">Go to the homepage</x-button>
        <x-button :href="route('contact')" variant="secondary">Tell us what you need</x-button>
    </div>
</x-page-header>

<x-section id="popular-pages" title="Popular pages">
    <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['services.index', 'Services', 'Websites, apps, custom software, SEO and marketing.'],
            ['portfolio', 'Work', 'Projects we have planned and built.'],
            ['estimator', 'Cost estimator', 'A rough price and timeline in a few steps.'],
            ['blog.index', 'Blog', 'Practical articles on software and SEO.'],
        ] as [$route, $label, $text])
            <li>
                <a href="{{ route($route) }}" class="card card-link group flex h-full flex-col p-6">
                    <h3 class="heading-3 group-hover:text-primary">{{ $label }}</h3>
                    <span class="mt-2 leading-relaxed text-slate-600">{{ $text }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</x-section>
@endsection
