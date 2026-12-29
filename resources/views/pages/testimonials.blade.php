@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged('Client Reviews', $testimonials))
@section('meta_description', 'Read what our clients have to say about working with ' . config('company.name') . ' on their custom websites, web applications, and software systems.')
@section('canonical', Seo::canonical($testimonials))
@unless ($indexable)
    {{-- Only samples so far, see Testimonial::real(). --}}
    @section('robots', 'noindex, follow')
@endunless

@section('content')
<div class="eyebrow-left">
<x-page-hero title="Client Reviews" image="page-reviews.webp" />

<section id="reviews" aria-labelledby="reviews-title" class="py-20 lg:py-[120px]">
    <div class="container-site">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <x-section-title id="reviews-title" label="Our clients" title="What clients say about working with us" class="max-w-xl" />
            {{-- Counted from real reviews only, so the samples never make a rating. --}}
            @if ($reviewCount)
                <div data-reveal class="shrink-0 font-heading font-medium text-dark">
                    <p class="text-5xl leading-tight">{{ $averageRating }}</p>
                    <x-stars :rating="$averageRating" class="mt-1 text-accent [&>svg]:h-5 [&>svg]:w-5" />
                    <p class="mt-2 text-lg">Based on {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</p>
                </div>
            @endif
        </div>

        <div class="mt-12 grid grid-cols-1 items-start gap-6 lg:grid-cols-[276px_minmax(0,1fr)] xl:gap-[30px]">
            <div data-reveal class="on-primary rounded-panel bg-dark p-[30px] text-white lg:sticky lg:top-32">
                <h3 class="font-heading text-2xl font-medium">Our work</h3>
                @if ($projectCount)
                    <p class="mt-4 font-heading text-3xl font-medium"><span data-count>{{ $projectCount }}</span>+</p>
                    <p class="mt-3">Projects in our portfolio</p>
                @endif
                <p class="mt-5"><a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 py-1 font-semibold text-accent underline-offset-4 hover:underline">See our projects <x-icon name="arrow-right" class="h-4 w-4" /></a></p>
                @if ($members->isNotEmpty())
                    <div class="mt-7 border-t border-white/25 pt-7">
                        <p class="mb-4 font-heading font-medium">The team behind them</p>
                        <x-avatar-group :$members />
                    </div>
                @endif
            </div>

            @if ($testimonials->isEmpty())
                <p class="lead">Reviews are coming soon.</p>
            @else
                <div>
                    <ul class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3 xl:gap-[30px]">
                        @foreach ($testimonials as $testimonial)
                            <li data-reveal data-delay="{{ $loop->index % 3 * 120 }}"><x-card.testimonial :$testimonial /></li>
                        @endforeach
                    </ul>
                    {{ $testimonials->links('partials.pagination') }}
                </div>
            @endif
        </div>
    </div>
</section>

@include('sections.cta')
</div>
@endsection
