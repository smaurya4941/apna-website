@extends('layouts.app')

@section('title', $project->meta_title ?? $project->title . ' | Case Study')
@section('meta_description', $project->meta_description ?? $project->title . ' case study by ' . config('company.name') . '. ' . $project->summary)
@section('share_image', $project->og_image ?: $project->cover_image ?: '')

@php $contactUrl = route('contact', array_filter(['service' => $project->services->first()?->slug])); @endphp

@section('content')
<x-page-header :title="$project->title" :intro="$project->summary" :crumbs="['Home' => route('home'), 'Work' => route('portfolio')]" />

<div class="section bg-white">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="space-y-12 lg:col-span-8">
            @if ($project->cover_url)
                <x-image :path="$project->cover_image" eager sizes="(min-width: 1024px) 800px, 100vw" width="960" height="540" class="aspect-video w-full rounded-xl border border-slate-200 object-cover" />
            @endif

            @if ($project->problem)
                <section aria-labelledby="problem">
                    <h2 id="problem" class="heading-2">The problem</h2>
                    <p class="lead mt-4">{{ $project->problem }}</p>
                </section>
            @endif

            @if ($project->solution)
                <section aria-labelledby="solution">
                    <h2 id="solution" class="heading-2">The solution</h2>
                    <p class="lead mt-4">{{ $project->solution }}</p>
                </section>
            @endif

            @if (! $project->problem && ! $project->solution)
                <section aria-labelledby="about-project">
                    <h2 id="about-project" class="heading-2">About this project</h2>
                    <p class="lead mt-4">Want to know how it works or what we could build for you? We are happy to walk you through it.</p>
                    <a href="{{ $contactUrl }}" class="text-link mt-5">Ask us about this project <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </section>
            @endif

            @if ($project->features)
                <section aria-labelledby="features">
                    <h2 id="features" class="heading-2">What we built</h2>
                    <ul class="mt-6 grid gap-x-10 gap-y-6 sm:grid-cols-2">
                        @foreach ($project->features as $feature)
                            <li class="border-t border-slate-300 pt-4">
                                <h3 class="heading-3">{{ $feature['title'] }}</h3>
                                @if ($feature['text'] ?? null)
                                    <p class="mt-1.5 leading-relaxed text-slate-600">{{ $feature['text'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($project->results)
                <section aria-labelledby="results">
                    <h2 id="results" class="heading-2">The outcome</h2>
                    <ul class="mt-5 space-y-3 text-lg text-dark">
                        @foreach ($project->results as $result)
                            <li class="flex gap-3"><x-icon name="check" class="mt-1 h-5 w-5 text-primary" /> {{ $result }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($project->images->isNotEmpty())
                <section aria-labelledby="screenshots">
                    <h2 id="screenshots" class="heading-2">Screenshots</h2>
                    <div class="mt-6 grid gap-6 md:grid-cols-2">
                        @foreach ($project->images as $image)
                            <x-image :path="$image->path" :alt="$image->alt_text" sizes="(min-width: 1024px) 400px, 100vw" class="w-full rounded-xl border border-slate-200" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside aria-label="Project details" class="lg:col-span-4">
            <div class="card p-6 lg:sticky lg:top-28">
                <dl class="space-y-5">
                    @if ($project->client_name)
                        <div><dt class="text-sm text-slate-600">Client</dt><dd class="mt-0.5 font-semibold text-dark">{{ $project->client_name }}</dd></div>
                    @endif
                    @if ($project->industry)
                        <div><dt class="text-sm text-slate-600">Industry</dt><dd class="mt-0.5 font-semibold text-dark">{{ $project->industry->name }}</dd></div>
                    @endif
                    @if ($project->completed_on)
                        <div><dt class="text-sm text-slate-600">Completed</dt><dd class="mt-0.5 font-semibold text-dark">{{ $project->completed_on->format('F Y') }}</dd></div>
                    @endif
                    @if ($project->services->isNotEmpty())
                        <div>
                            <dt class="text-sm text-slate-600">Services</dt>
                            @foreach ($project->services as $service)
                                <dd class="mt-0.5"><a href="{{ route('services.show', $service) }}" class="text-link">{{ $service->title }}</a></dd>
                            @endforeach
                        </div>
                    @endif
                    @if ($project->technologies->isNotEmpty())
                        <div>
                            <dt class="text-sm text-slate-600">Technologies</dt>
                            <dd class="mt-2 flex flex-wrap gap-2">
                                @foreach ($project->technologies as $technology)
                                    <span class="tag">{{ $technology->name }}</span>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
                <div class="mt-7 grid gap-3">
                    <x-button :href="$contactUrl">Discuss a similar project</x-button>
                    @if ($project->live_url)
                        <x-button :href="$project->live_url" variant="secondary" target="_blank" rel="noopener noreferrer">Visit the live website</x-button>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div>

@if ($relatedProjects->isNotEmpty())
    <x-section id="related-projects" title="Related projects" soft :more="['All projects' => route('portfolio')]">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($relatedProjects as $related)
                <li><x-card.project :project="$related" /></li>
            @endforeach
        </ul>
    </x-section>
@endif
@endsection
