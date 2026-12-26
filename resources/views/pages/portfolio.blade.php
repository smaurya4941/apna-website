@extends('layouts.app')

@section('title', 'Our Work')
@section('meta_description', 'See projects by ' . config('company.name') . ': school management, inventory, attendance, healthcare, AI and e-commerce systems.')

@section('content')
<x-page-header title="Real projects, real solutions" intro="Websites, platforms and systems built to solve real business problems." />

<section class="section bg-white" aria-label="Projects" x-data="{ filter: 'all' }">
    <div class="container-site">
        @if ($industries->count() > 1)
            <div role="group" aria-label="Filter by industry" class="mb-10 flex flex-wrap gap-2.5">
                @foreach (['all' => 'All projects'] + $industries->pluck('name', 'slug')->all() as $key => $label)
                    <button type="button" @click="filter = @js($key)" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}" :aria-pressed="(filter === @js($key)).toString()"
                            class="btn btn-sm border-slate-300 bg-white text-dark hover:border-primary aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-white">{{ $label }}</button>
                @endforeach
            </div>
        @endif

        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                <li x-show="filter === 'all' || filter === @js($project->industry?->slug)"><x-card.project :$project heading="h2" /></li>
            @endforeach
        </ul>
    </div>
</section>

<x-cta title="Have a similar project in mind?" text="Tell us how you work today and we will suggest a solution that fits.">
    <x-button :href="route('contact')" variant="inverse">Talk to Us</x-button>
    <x-button :href="route('estimator')" variant="outline-inverse">Estimate the Cost</x-button>
</x-cta>
@endsection
