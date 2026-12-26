@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.header :title="'Welcome, '.auth()->user()->name" text="Choose what you want to update on the website." />

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'team' => ['Team members', 'admin.team.index'],
            'services' => ['Services', 'admin.services.index'],
            'projects' => ['Projects', 'admin.projects.index'],
            'faqs' => ['FAQs', 'admin.faqs.index'],
            'posts' => ['Blog posts', 'admin.blog.posts.index'],
            'testimonials' => ['Testimonials', 'admin.testimonials.index'],
        ] as $key => [$label, $route])
            <a href="{{ route($route) }}" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition-colors hover:border-blue-400">
                <span class="block text-3xl font-bold text-gray-900">{{ $counts[$key] }}</span>
                <span class="mt-1 block font-medium text-gray-600">{{ $label }}</span>
            </a>
        @endforeach
    </div>
@endsection
