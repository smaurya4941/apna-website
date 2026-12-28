@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged($industry ? $industry->name.' Projects' : 'Our Work', $projects))
@section('meta_description', Seo::paged('See projects by '.config('company.name').': school management, inventory, attendance, healthcare, AI and e-commerce systems.', $projects))
@section('canonical', Seo::canonical($projects))
@if ($industry)
    @section('robots', 'noindex, follow')
@endif

@section('content')
@if ($industry)
    <x-page-hero :title="$industry->name.' Projects'" image="page-work.webp" :current="$industry->name" :crumbs="['Home' => route('home'), 'Work' => route('portfolio')]" />
@else
    <x-page-hero title="Our Work" image="page-work.webp" current="Work" />
@endif

<section id="projects" aria-labelledby="projects-title" class="py-20 lg:py-[120px]">
    <div class="mx-auto w-full max-w-[1720px] px-5 lg:px-10">
        <h2 id="projects-title" class="sr-only">Projects</h2>
        @if ($industry)
            <p class="mb-12 text-center"><x-button :href="route('portfolio')" variant="secondary">All Projects <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
        @endif
        @if ($projects->isEmpty())
            <p class="lead text-center">Our projects are coming soon.</p>
        @else
            {{-- Flex, so that a short last row stands in the middle. --}}
            <ul class="flex flex-wrap justify-center gap-x-6 gap-y-[30px]">
                @foreach ($projects as $project)
                    <li data-reveal data-delay="{{ $loop->index % 4 * 120 }}" class="w-full sm:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)] xl:w-[calc((100%-4.5rem)/4)]"><x-card.project-panel :$project /></li>
                @endforeach
            </ul>
            {{ $projects->links('partials.pagination') }}
        @endif
    </div>
</section>
@endsection
