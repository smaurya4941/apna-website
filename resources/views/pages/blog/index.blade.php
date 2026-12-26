@extends('layouts.app')

@section('title', 'Blog & Insights')
@section('meta_description', 'Discover the latest insights on web development, Laravel, React, and business software solutions.')

@section('content')
<x-page-header title="Blog" intro="Practical articles on web development, business software and getting found online.">
    @include('pages.blog.categories', ['current' => null])
</x-page-header>

<section class="section bg-white" aria-label="Articles">
    <div class="container-site">
        @if (! $featuredPost)
            <p class="lead">Our first articles are coming soon.</p>
        @endif
        {{-- The newest post opens the first page only. --}}
        @if ($featuredPost && $latestPosts->onFirstPage())
            <div class="mb-8"><x-card.post :post="$featuredPost" wide /></div>
        @endif
        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($latestPosts as $post)
                <li><x-card.post :$post /></li>
            @endforeach
        </ul>
        {{ $latestPosts->links('partials.pagination') }}
    </div>
</section>
@endsection
