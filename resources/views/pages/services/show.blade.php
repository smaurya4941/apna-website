@extends('layouts.app')

@section('title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? $service->summary ?? '')

@section('content')
<div class="min-h-screen bg-slate-50 pb-16 pt-24 sm:pb-20 sm:pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @include('pages.services.partials.breadcrumb', ['current' => $service->title])

        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <h1 class="mb-6 text-4xl font-extrabold leading-tight text-dark md:text-5xl">{{ $service->title }}</h1>
                <p class="mb-8 text-lg text-slate-600 sm:text-xl">{{ $service->summary }}</p>
                <a href="{{ route('contact', ['service' => $service->slug]) }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-3 font-semibold text-white shadow-lg transition-colors hover:bg-blue-700">
                    Get a Quote
                </a>
            </div>

            @if ($service->benefits)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="mb-4 text-lg font-bold text-dark">Key benefits</h2>
                    <ul class="space-y-3 text-slate-700">
                        @foreach ($service->benefits as $benefit)
                            <li class="flex gap-3"><span class="text-primary" aria-hidden="true">✓</span>{{ $benefit }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @if ($service->body)
            <div class="mt-16 max-w-3xl space-y-4 text-lg leading-relaxed text-slate-700">
                {!! nl2br(e($service->body)) !!}
            </div>
        @endif

        @include('pages.services.partials.related-and-cta')
    </div>
</div>
@endsection
