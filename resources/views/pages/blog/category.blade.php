@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged($category->name . ' Articles', $posts))
@section('meta_description', Seo::paged($category->description ?: 'Articles about ' . $category->name . ' from the team at ' . config('company.name') . '.', $posts))
@section('canonical', Seo::canonical($posts))
@if ($posts->isEmpty())
    @section('robots', 'noindex, follow')
@endif

@section('content')
<x-page-header :title="$category->name" :intro="$category->description" :crumbs="['Home' => route('home'), 'Blog' => route('blog.index')]">
    @include('pages.blog.categories', ['current' => $category])
</x-page-header>

<section class="section bg-white" aria-label="Articles">
    <div class="container-site">
        @if ($posts->isEmpty())
            <p class="lead">There are no articles in this category yet. <a href="{{ route('blog.index') }}" class="text-link">See all posts</a></p>
        @else
            <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <li><x-card.post :$post /></li>
                @endforeach
            </ul>
            {{ $posts->links('partials.pagination') }}
        @endif
    </div>
</section>
@endsection
