@extends('layouts.app')

@section('title', 'Web, Mobile App & Software Development')
@section('meta_description', config('company.name') . ' builds websites, web applications, mobile apps and CRM systems, and helps businesses in India and beyond get found through SEO.')

@section('content')
    @include('sections.hero')
    @include('sections.problem_solution')
    @include('sections.services')
    @include('sections.why_choose_us')
    @include('sections.process')
    @include('sections.projects')
    @include('sections.testimonials')
    @include('sections.estimator_preview')
    @include('sections.faq')
@endsection
