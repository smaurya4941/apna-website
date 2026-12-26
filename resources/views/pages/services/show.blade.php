@extends('layouts.app')

@section('title', $service->meta_title ?? $service->title)
@section('meta_description', $service->meta_description ?? $service->summary)
@section('share_image', $service->og_image ?? '')

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::service($service)" />
@endpush

@php $quoteUrl = route('contact', ['service' => $service->slug]); @endphp

@section('content')
<x-page-header :title="$service->headline ?? $service->title" :current="$service->title" :intro="$service->intro ?? $service->summary"
               :crumbs="['Home' => route('home'), 'Services' => route('services.index'), $service->category->name => route('services.index').'#'.$service->category->slug]">
    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <x-button :href="$quoteUrl">Get a Quote</x-button>
        <x-button :href="$projects->isNotEmpty() ? '#related-work' : route('portfolio')" variant="secondary">See Our Work</x-button>
    </div>
    @if ($service->benefits)
        <ul aria-label="Key benefits" class="mt-10 grid gap-x-10 gap-y-3 border-t border-slate-200 pt-8 text-dark sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($service->benefits as $benefit)
                <li class="flex gap-3 font-medium"><x-icon name="check" class="mt-0.5 h-5 w-5 text-primary" /> {{ $benefit }}</li>
            @endforeach
        </ul>
    @endif
</x-page-header>

@if ($service->features || $service->body)
    <x-section id="what-we-do" title="What we do">
        @if ($service->features)
            <ul class="grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($service->features as $feature)
                    <li class="border-t border-slate-300 pt-5">
                        <h3 class="heading-3">{{ $feature['title'] }}</h3>
                        @if ($feature['text'] ?? null)
                            <p class="mt-2 leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        @if ($service->body)
            <div class="lead max-w-3xl {{ $service->features ? 'mt-10' : '' }}">{!! nl2br(e($service->body)) !!}</div>
        @endif
    </x-section>
@endif

<x-section id="how-we-work" title="How we work" soft>
    <x-steps :steps="$service->processSteps()" />
</x-section>

@if ($projects->isNotEmpty())
    <x-section id="related-work" title="Related work" :more="['All projects' => route('portfolio')]">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <li><x-card.project :$project /></li>
            @endforeach
        </ul>
    </x-section>
@endif

@if ($faqs->isNotEmpty())
    <x-section id="faq" title="Frequently asked questions" split :soft="$projects->isNotEmpty()">
        <x-faq-list :$faqs />
    </x-section>
@endif

@if ($relatedServices->isNotEmpty())
    <x-section id="related-services" title="Related services" :soft="$projects->isEmpty()" :more="['All services' => route('services.index')]">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($relatedServices as $related)
                <li><x-card.service :service="$related" /></li>
            @endforeach
        </ul>
    </x-section>
@endif

<x-cta title="Tell us what you need" text="Share your goals and we will suggest a clear next step for your project.">
    <x-button :href="$quoteUrl" variant="inverse">Get a Quote</x-button>
    @if ($service->hasEstimate())
        <x-button :href="route('estimator', ['service' => $service->slug])" variant="outline-inverse">Estimate the Cost</x-button>
    @else
        <x-button :href="config('company.whatsapp_url')" variant="outline-inverse" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</x-button>
    @endif
</x-cta>
@endsection
