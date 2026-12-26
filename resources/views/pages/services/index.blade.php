@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'Explore services from ' . config('company.name') . ': websites, mobile apps, desktop and custom software, SEO and digital marketing.')

@section('content')
<section class="bg-slate-50 pb-12 pt-28 sm:pb-16 sm:pt-36">
    <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-dark sm:text-5xl">Software and digital marketing services</h1>
        <p class="mx-auto mt-4 max-w-2xl text-lg text-slate-600">From your first website to the software that runs your business, and the marketing that brings customers to it.</p>
        <nav aria-label="Service groups" class="mt-8 flex flex-wrap justify-center gap-2 sm:gap-3">
            @foreach ($categories as $category)
                <a href="#{{ $category->slug }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:border-primary hover:text-primary">{{ $category->name }}</a>
            @endforeach
        </nav>
    </div>
</section>

@foreach ($categories as $category)
    <section id="{{ $category->slug }}" class="scroll-mt-16 py-14 sm:scroll-mt-20 sm:py-16 {{ $loop->odd ? 'bg-white' : 'bg-slate-50' }}" aria-labelledby="{{ $category->slug }}-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="{{ $category->slug }}-title" class="text-2xl font-bold text-dark sm:text-3xl">{{ $category->name }}</h2>
            @if ($category->summary)
                <p class="mt-2 max-w-2xl text-lg text-slate-600">{{ $category->summary }}</p>
            @endif
            <ul class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($category->services as $service)
                    <li><x-card.service :$service /></li>
                @endforeach
            </ul>
        </div>
    </section>
@endforeach

<section class="bg-primary py-16 text-center text-white sm:py-20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold sm:text-4xl">Not sure what you need?</h2>
        <p class="mt-4 text-lg text-blue-100">Describe the problem in your own words. We will suggest a suitable approach.</p>
        <a href="{{ route('contact') }}" class="mt-8 inline-flex rounded-full bg-white px-8 py-3.5 font-bold text-primary transition-colors hover:bg-slate-100">Talk to Us</a>
    </div>
</section>
@endsection
