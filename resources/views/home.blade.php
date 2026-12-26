@extends('layouts.app')

@section('title', 'Web, Mobile App & Software Development')
@section('meta_description', config('company.name') . ' builds websites, web applications, mobile apps and CRM systems, and helps businesses in India and beyond get found through SEO.')

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::website()" />
@endpush

@section('content')
    @include('sections.hero')
    @include('sections.technologies')
    @include('sections.services')
    @include('sections.projects')
    @include('sections.process')
    @include('sections.team')
    @include('sections.testimonials')
    @include('sections.faq')
    @include('sections.contact')
@endsection
