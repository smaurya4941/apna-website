@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact ' . config('company.name') . ' about your website, app, software or SEO project. Call, email, message us on WhatsApp or send your requirements online.')

@php
    // Icon, title, and lines of [text, link].
    $details = [
        ['pin', 'Our Address', [[config('company.address.locality').', '.config('company.address.country'), null]]],
        ['phone', 'Contact Number', [[config('company.phone'), config('company.phone_url')], ['Chat on WhatsApp', config('company.whatsapp_url')]]],
        ['mail', 'Email Address', [[config('company.email'), config('company.email_url')]]],
        ['clock', 'Response Time', [['Usually within 24 hours', null]]],
    ];
@endphp

@section('content')
<x-page-hero title="Contact Us" image="page-contact.webp" />

<div class="container-site grid gap-14 py-20 lg:py-[120px] xl:grid-cols-[7fr_5fr] xl:gap-6">
    <section id="contact-information" aria-labelledby="contact-information-title">
        <h2 id="contact-information-title" data-split class="title-lg">Contact Information</h2>
        <p data-reveal class="mt-4 max-w-[40rem] leading-relaxed">Tell us what you need, or call or message us directly. The first conversation is free. Want a rough price first? Use our <a href="{{ route('estimator') }}" class="font-medium text-primary underline underline-offset-4 hover:text-dark">cost estimator</a>.</p>
        <dl class="mt-9 grid gap-x-6 gap-y-9 md:grid-cols-2">
            @foreach ($details as [$icon, $label, $lines])
                {{-- The icon is inside the label, because a <dl> group may only hold <dt> and <dd>. --}}
                <div data-reveal data-delay="{{ $loop->index * 120 }}" class="relative min-h-[70px] pl-[100px]">
                    <dt class="font-heading text-lg font-medium leading-tight text-dark"><span class="absolute left-0 top-0 flex h-[70px] w-[70px] items-center justify-center rounded-[20px] bg-soft text-primary"><x-icon :name="$icon" class="h-8 w-8" stroke-width="1.75" /></span>{{ $label }}</dt>
                    @foreach ($lines as [$text, $url])
                        <dd class="mt-1 leading-relaxed [overflow-wrap:anywhere]">@if ($url)<a href="{{ $url }}" @if (str_starts_with($url, 'https')) target="_blank" rel="noopener noreferrer" @endif class="transition-colors hover:text-primary">{{ $text }}</a>@else{{ $text }}@endif</dd>
                    @endforeach
                </div>
            @endforeach
        </dl>
        <div data-reveal class="mt-10">
            <h3 class="text-2xl font-medium text-dark">Follow Us on Social Media</h3>
            <p class="mt-3 leading-relaxed">See our latest projects, articles and company news.</p>
            <x-social-links circle="h-11 w-11 border-slate-300 text-ink" class="mt-5 gap-2.5" />
        </div>
    </section>

    <section id="enquiry" aria-labelledby="enquiry-title" data-reveal class="self-start rounded-panel border border-slate-300 bg-white px-5 py-10 sm:px-10 sm:py-[50px]">
        <h2 id="enquiry-title" class="mb-5 text-2xl font-medium text-dark">Send Us a Message</h2>
        @include('partials.enquiry-form', ['full' => true])
    </section>
</div>

<x-area-map wide class="h-[400px] lg:h-[540px]" />
@endsection
