@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Contact ' . config('company.name') . ' about your website, app, software or SEO project. Call, email, message us on WhatsApp or send your requirements online.')

@section('content')
<x-page-header title="Let's discuss your project" intro="Send us your requirements, or call or message us directly. There is no charge for the first conversation." />

<div class="section bg-white">
    <div class="container-site grid gap-14 lg:grid-cols-12">
        <section aria-labelledby="enquiry" class="lg:col-span-7">
            <h2 id="enquiry" class="heading-2 mb-6">Send an enquiry</h2>
            @include('partials.enquiry-form', ['full' => true])
        </section>
        <section aria-labelledby="contact-details" class="lg:col-span-4 lg:col-start-9">
            <h2 id="contact-details" class="heading-2 mb-6">Contact details</h2>
            @include('partials.contact-details')
            <div class="mt-8 border-t border-slate-200 pt-6">
                <p class="text-slate-600">Want a rough price first?</p>
                <a href="{{ route('estimator') }}" class="text-link mt-1">Use the cost estimator <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
        </section>
    </div>
</div>
@endsection
