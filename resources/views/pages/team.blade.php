@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the people behind ' . config('company.name') . ' who design, build and support your website, app or software project.')

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::people($members)" />
@endpush

@section('content')
<div class="eyebrow-left">
<x-page-hero title="Our Team" image="page-team.webp" />

<section id="team" aria-labelledby="team-title" class="py-20 lg:py-[120px]">
    <div class="container-site">
        <x-section-title id="team-title" label="Expert team" title="Meet the leadership team" center class="mx-auto max-w-2xl" />
        @if ($members->isEmpty())
            <p class="lead mt-6 text-center">Team profiles are coming soon.</p>
        @else
            <ul class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($members as $member)
                    <li data-reveal data-delay="{{ ($loop->index % 4) * 120 }}"><x-card.team :$member profile /></li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
</div>
@endsection
