@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged('Client Reviews', $testimonials))
@section('meta_description', 'Read what our clients have to say about working with ' . config('company.name') . ' on their custom websites, web applications, and software systems.')
@section('canonical', Seo::canonical($testimonials))
@unless ($indexable)
    {{-- Only samples so far, see Testimonial::anyReal(). --}}
    @section('robots', 'noindex, follow')
@endunless

@section('content')
<x-page-header title="What clients say about us" intro="Reviews of our websites, web applications and software systems." />

<section class="section bg-white" aria-label="Reviews">
    <div class="container-site">
        @if ($testimonials->isEmpty())
            <p class="lead">Reviews are coming soon.</p>
        @else
            <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <li><x-card.testimonial :$testimonial /></li>
                @endforeach
            </ul>
            {{ $testimonials->links('partials.pagination') }}
        @endif
    </div>
</section>

<x-cta title="Ready to start your project?" text="Get a rough price in a few steps, or tell us what you need.">
    <x-button :href="route('estimator')" variant="inverse">Get a Quote</x-button>
    <x-button :href="route('contact')" variant="outline-inverse">Talk to Us</x-button>
</x-cta>
@endsection
