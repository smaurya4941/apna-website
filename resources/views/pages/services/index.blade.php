@extends('layouts.app')

@section('title', 'Our Services')
@section('meta_description', 'Explore website development, SEO services, app development, CRM development, school management systems and website optimization from ' . config('company.name') . '.')

@section('content')
    <div style="padding-top: 5rem;" class="bg-slate-50 min-h-screen transition-colors duration-200">
        @include('sections.services')
    </div>
@endsection
