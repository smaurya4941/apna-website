@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Meet ' . config('company.name') . ', a software team in ' . config('company.address.locality') . '. Learn how we work, the technologies we use and what we value.')

@php
    $principles = [
        'Transparency' => 'You always know how the project is going and exactly what you are paying for.',
        'Scalability' => 'We build for the growth you expect, not only for what you need today.',
        'Security' => 'We follow secure development practices to protect your data.',
        'Performance' => 'Pages and screens load quickly, on phones as well as on office computers.',
        'Long-term support' => 'We stay available for fixes and improvements after launch.',
    ];
    $technologies = [
        'Laravel' => 'Laravel, Livewire, Inertia, Forge, Vapor',
        'Front end' => 'Vue.js, React, Tailwind CSS, Alpine.js',
        'MERN stack' => 'MongoDB, Express, React, Node.js',
        'Back end' => 'PHP, Node.js, Python, REST APIs, GraphQL',
        'Databases' => 'MySQL, PostgreSQL, Redis, MongoDB',
        'Tools and hosting' => 'Git, Docker, CI/CD, AWS, DigitalOcean',
    ];
@endphp

@section('content')
<x-page-header title="We help businesses build better digital systems" intro="We work with businesses, startups, educational institutes and entrepreneurs on websites and software that improve operations and customer experience." />

<x-section id="our-story" title="Our story">
    <div class="grid gap-12 lg:grid-cols-12">
        <div class="space-y-5 text-lg leading-relaxed text-slate-600 lg:col-span-7">
            <p>We started by building simple websites, and soon saw that the real value of digital systems lies deeper.</p>
            <p>Working across industries, we kept meeting the same problems: slow manual work, tools that do not talk to each other, and systems that cannot keep up with growth.</p>
            <p>So we focused on solving operational problems with technology. Today we build custom software that supports the daily work of our clients, along with the websites and marketing that bring customers to them.</p>
        </div>
        <dl class="space-y-8 border-l-2 border-primary pl-6 lg:col-span-4 lg:col-start-9">
            <div>
                <dt class="heading-3">Our mission</dt>
                <dd class="mt-2 leading-relaxed text-slate-600">Help organizations move their operations to reliable, modern software.</dd>
            </div>
            <div>
                <dt class="heading-3">Our vision</dt>
                <dd class="mt-2 leading-relaxed text-slate-600">Digital solutions that grow with our clients and make a measurable difference to their business.</dd>
            </div>
        </dl>
    </div>
</x-section>

<x-section id="principles" title="What you can expect from us" soft>
    <dl class="divide-y divide-slate-200 border-y border-slate-200">
        @foreach ($principles as $principle => $text)
            <div class="grid gap-1 py-5 sm:grid-cols-12 sm:gap-8">
                <dt class="heading-3 sm:col-span-4">{{ $principle }}</dt>
                <dd class="leading-relaxed text-slate-600 sm:col-span-8">{{ $text }}</dd>
            </div>
        @endforeach
    </dl>
</x-section>

<x-section id="technologies" title="Technologies and tools" :more="['Our services' => route('services.index')]">
    <dl class="grid gap-x-10 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($technologies as $area => $tools)
            <div class="border-t border-slate-300 pt-5">
                <dt class="heading-3">{{ $area }}</dt>
                <dd class="mt-2 leading-relaxed text-slate-600">{{ $tools }}</dd>
            </div>
        @endforeach
    </dl>
</x-section>

@include('sections.team')

<x-cta title="Let's discuss your project" text="Tell us what slows your team down. We will suggest what to build first.">
    <x-button :href="route('contact')" variant="inverse">Talk to Us</x-button>
</x-cta>
@endsection
