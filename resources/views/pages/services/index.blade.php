@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'Explore services from ' . config('company.name') . ': websites, mobile apps, desktop and custom software, SEO and digital marketing.')

@section('content')
<x-page-header title="Software and digital marketing services" intro="From your first website to the software that runs your business, and the marketing that brings customers to it.">
    <nav aria-label="Service groups" class="mt-8 flex flex-wrap gap-2.5">
        @foreach ($categories as $category)
            <x-button href="#{{ $category->slug }}" variant="secondary" small>{{ $category->name }}</x-button>
        @endforeach
    </nav>
</x-page-header>

@foreach ($categories as $category)
    <x-section :id="$category->slug" :title="$category->name" :intro="$category->summary" :soft="$loop->even">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($category->services as $service)
                <li><x-card.service :$service /></li>
            @endforeach
        </ul>
    </x-section>
@endforeach

<x-cta title="Not sure what you need?" text="Describe the problem in your own words. We will suggest a suitable approach.">
    <x-button :href="route('contact')" variant="inverse">Talk to Us</x-button>
</x-cta>
@endsection
