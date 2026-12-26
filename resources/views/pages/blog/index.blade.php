@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged('Blog: Web Development, Software and SEO', $latestPosts))
@section('meta_description', Seo::paged('Practical articles for business owners on websites, custom software, costs and SEO, written in plain language.', $latestPosts))
@section('canonical', Seo::canonical($latestPosts))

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
