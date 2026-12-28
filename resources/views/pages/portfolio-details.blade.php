@extends('layouts.app')

@section('title', $project->meta_title ?? $project->title . ' | Case Study')
@section('meta_description', $project->meta_description ?? $project->title . ' case study by ' . config('company.name') . '. ' . $project->summary)
@section('share_image', $project->og_image ?: $project->cover_image ?: '')

@php
    $service = $project->services->first();
    $contactUrl = route('contact', array_filter(['service' => $service?->slug]));
    $title = 'text-2xl font-medium leading-[1.35] text-dark md:text-4xl';
    $offers = array_slice(array_column($service?->features ?: \App\Models\Service::STANDARD_PROCESS, 'title'), 0, 4);
    // Two screenshots stand beside the project information, the others have their own section.
    [$firstImages, $moreImages] = [$project->images->take(2), $project->images->skip(2)];
@endphp

@section('content')
{{-- The project title is the main heading of the page, so the photo header is not a heading here. --}}
<x-page-hero title="Project Details" heading="p" image="page-work.webp" :current="$project->title" shown="Project Details" :crumbs="['Home' => route('home'), 'Work' => route('portfolio')]" />

<div class="container-site py-20 lg:py-[120px]">
    @if ($project->cover_url)
        <x-image :path="$project->largeCover()" eager sizes="(min-width: 1280px) 1216px, 100vw" width="1400" height="607" class="mb-[50px] aspect-[4/3] w-full rounded-panel object-cover sm:aspect-[1176/510]" />
    @endif

    <div class="grid gap-x-6 gap-y-12 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <div>
            <h1 class="text-balance {{ $title }}">{{ $project->title }}</h1>
            <p class="mt-6 text-lg leading-relaxed">{{ $project->summary }}</p>
            @if ($project->problem)
                <section aria-labelledby="problem" class="mt-8">
                    <h2 id="problem" class="text-2xl font-medium text-dark">The problem</h2>
                    <p class="mt-3 text-lg leading-relaxed">{!! nl2br(e($project->problem)) !!}</p>
                </section>
            @elseif (! $project->solution)
                <section aria-labelledby="about-project" class="mt-8">
                    <h2 id="about-project" class="text-2xl font-medium text-dark">About this project</h2>
                    <p class="mt-3 text-lg leading-relaxed">Want to know how it works or what we could build for you? We are happy to walk you through it.</p>
                </section>
            @endif
            @if ($firstImages->isNotEmpty())
                <div class="mt-[30px] grid gap-6 md:grid-cols-2">
                    @foreach ($firstImages as $image)
                        <x-image :path="$image->path" :alt="$image->alt_text" sizes="(min-width: 768px) 400px, 100vw" width="800" height="466" data-reveal class="aspect-[376/219] w-full rounded-panel border border-slate-200 object-cover {{ $loop->count === 1 ? 'md:col-span-2' : '' }}" />
                    @endforeach
                </div>
            @endif
        </div>

        <aside aria-labelledby="project-information" class="self-start rounded-panel border-t-[3px] border-accent bg-soft p-[30px] sm:p-10">
            <h2 id="project-information" class="{{ $title }}">Project Information</h2>
            <span aria-hidden="true" class="mb-1 mt-5 block h-px w-[140px] bg-accent"></span>
            <dl class="divide-y divide-slate-300 [&>div]:flex [&>div]:items-start [&>div]:justify-between [&>div]:gap-6 [&>div]:py-5 [&_dd]:text-right [&_dd]:font-medium [&_dd]:text-dark">
                @if ($project->completed_on)
                    <div><dt>Completed:</dt><dd>{{ $project->completed_on->format('F Y') }}</dd></div>
                @endif
                @if ($project->client_name)
                    <div><dt>Client:</dt><dd>{{ $project->client_name }}</dd></div>
                @endif
                @if ($project->industry)
                    <div><dt>Category:</dt><dd><a href="{{ route('portfolio', ['industry' => $project->industry->slug]) }}" class="hover:text-primary hover:underline">{{ $project->industry->name }}</a></dd></div>
                @endif
                @if ($project->services->isNotEmpty())
                    <div><dt>{{ Str::plural('Service', $project->services->count()) }}:</dt>
                        <dd>@foreach ($project->services as $item)<a href="{{ route('services.show', $item) }}" class="block hover:text-primary hover:underline">{{ $item->title }}</a>@endforeach</dd></div>
                @endif
                @if ($project->technologies->isNotEmpty())
                    <div><dt>Technologies:</dt><dd>{{ $project->technologies->pluck('name')->join(', ') }}</dd></div>
                @endif
                @if ($project->live_url)
                    <div><dt>Website:</dt><dd><a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="text-primary underline underline-offset-4">Visit live website</a></dd></div>
                @endif
            </dl>
        </aside>
    </div>

    @if ($project->solution || $project->features)
        <section aria-labelledby="solution" class="mt-14">
            <h2 id="solution" class="{{ $title }}">What we built</h2>
            @if ($project->solution)
                <p data-reveal class="mt-6 text-lg leading-relaxed">{!! nl2br(e($project->solution)) !!}</p>
            @endif
            @if ($project->features)
                <ul class="mt-9 grid gap-x-6 gap-y-9 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($project->features as $feature)
                        <li data-reveal data-delay="{{ $loop->index % 3 * 100 }}">
                            <h3 class="flex items-start gap-3 text-xl font-medium leading-snug text-dark"><span class="mt-0.5 flex h-[22px] w-[22px] shrink-0 items-center justify-center rounded-full bg-accent"><x-icon name="check" class="h-3 w-3" stroke-width="3" /></span>{{ $feature['title'] }}</h3>
                            @if ($feature['text'] ?? null)
                                <p class="mt-4 leading-relaxed">{{ $feature['text'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($project->results)
        <section aria-labelledby="results" class="mt-14">
            <h2 id="results" class="{{ $title }}">The results of our project</h2>
            <ul data-reveal class="mt-7 grid gap-x-6 gap-y-4 text-lg text-dark md:grid-cols-2 lg:grid-cols-3">
                @foreach ($project->results as $result)
                    <li class="flex items-start gap-3"><x-icon name="check" class="mt-1 h-5 w-5 text-primary" />{{ $result }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($moreImages->isNotEmpty())
        <section aria-labelledby="screenshots" class="mt-14">
            <h2 id="screenshots" class="{{ $title }}">More screenshots</h2>
            <div class="mt-7 grid gap-6 md:grid-cols-2">
                @foreach ($moreImages as $image)
                    <x-image :path="$image->path" :alt="$image->alt_text" sizes="(min-width: 768px) 600px, 100vw" data-reveal class="w-full rounded-panel border border-slate-200" />
                @endforeach
            </div>
        </section>
    @endif

    <section aria-labelledby="similar" class="mt-16 grid items-center gap-x-6 gap-y-10 xl:grid-cols-2">
        <div>
            <h2 id="similar" class="{{ $title }}">Need something similar?</h2>
            <p class="mt-5 text-lg leading-relaxed">{{ $service?->summary ?? 'Tell us how you work today and we will suggest a solution that fits.' }}</p>
            <ul class="mt-6 space-y-4">
                @foreach ($offers as $offer)
                    <li class="flex items-start gap-3"><x-icon name="arrow-right" class="mt-1 h-4 w-4 text-primary" />{{ $offer }}</li>
                @endforeach
            </ul>
            <p class="mt-8"><x-button :href="$contactUrl">Discuss a Similar Project <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
        </div>
        <img data-reveal src="{{ asset($service?->picture() ?? 'images/services/default.webp') }}" alt="" width="1400" height="607" loading="lazy" decoding="async" class="aspect-[576/336] w-full rounded-panel object-cover">
    </section>

    @if ($next)
        <nav aria-label="More projects" class="mt-[60px] flex flex-col justify-between gap-[30px] rounded-panel border border-slate-200 p-[30px] sm:flex-row sm:p-10">
            @foreach (array_filter(['Prev' => $previous, 'Next' => $next]) as $label => $other)
                <a href="{{ route('portfolio.details', $other) }}" rel="{{ strtolower($label) }}" class="group flex min-w-0 items-center gap-4 {{ $label === 'Next' ? 'sm:ml-auto sm:flex-row-reverse sm:text-right' : '' }}">
                    <span class="h-[60px] w-[60px] shrink-0 overflow-hidden rounded-full bg-navy-lines">
                        @if ($other->cover_url)<x-image :path="$other->cover_image" sizes="60px" width="60" height="60" class="h-full w-full object-cover" />@endif
                    </span>
                    <span class="min-w-0"><span class="block font-heading text-2xl font-medium text-dark transition-colors group-hover:text-primary">{{ $label }}</span>{{ $other->title }}</span>
                </a>
            @endforeach
        </nav>
    @endif
</div>
@endsection
