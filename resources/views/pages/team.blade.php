@extends('layouts.app')

@section('title', 'Our Team')
@section('meta_description', 'Meet the people behind ' . config('company.name') . ' who design, build and support your website, app or software project.')

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::people($members)" />
@endpush

@section('content')
<x-page-header title="Meet Our Team" intro="You work directly with the people who plan, build and support your project." />

<section class="section bg-white" aria-label="Team members">
    <div class="container-site">
        @if ($members->isEmpty())
            <p class="lead">Team profiles are coming soon.</p>
        @else
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($members as $member)
                    <li><x-card.member :$member /></li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

<x-cta title="Have a project in mind?" text="Tell us what you need and we will suggest a clear next step.">
    <x-button :href="route('contact')" variant="inverse">Talk to Us</x-button>
</x-cta>
@endsection
