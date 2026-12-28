@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged($category->name . ' Articles', $posts))
@section('meta_description', Seo::paged($category->description ?: 'Articles about ' . $category->name . ' from the team at ' . config('company.name') . '.', $posts))
@section('canonical', Seo::canonical($posts))
@if ($posts->isEmpty())
    @section('robots', 'noindex, follow')
@endif

@section('content')
<x-page-hero :title="$category->name" image="page-blog.webp" :crumbs="['Home' => route('home'), 'Blog' => route('blog.index')]" />

<section class="py-20 lg:py-[120px]" aria-label="Articles">
    <div class="container-site">
        @if ($category->description)
            <p class="lead mx-auto mb-12 max-w-2xl text-center">{{ $category->description }}</p>
        @endif
        @if ($posts->isEmpty())
            <p class="lead text-center">There are no articles in this category yet. <a href="{{ route('blog.index') }}" class="text-link">See all posts</a></p>
        @else
            <ul class="grid gap-x-6 gap-y-[30px] sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($posts as $post)
                    <li data-reveal data-delay="{{ $loop->index % 3 * 120 }}"><x-card.post :$post /></li>
                @endforeach
            </ul>
            {{ $posts->links('partials.pagination') }}
            <p class="mt-12 text-center"><x-button :href="route('blog.index')" variant="secondary">See all posts</x-button></p>
        @endif
    </div>
</section>
@endsection
