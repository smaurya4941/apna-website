@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged('Blog: Web Development, Software and SEO', $posts))
@section('meta_description', Seo::paged('Practical articles for business owners on websites, custom software, costs and SEO, written in plain language.', $posts))
@section('canonical', Seo::canonical($posts))

@section('content')
<x-page-hero title="Our Blog" image="page-blog.webp" />

<section class="py-20 lg:py-[120px]" aria-label="Articles">
    <div class="container-site">
        @if ($posts->isEmpty())
            <p class="lead text-center">Our first articles are coming soon.</p>
        @else
            <ul class="grid gap-x-6 gap-y-[30px] sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($posts as $post)
                    <li data-reveal data-delay="{{ $loop->index % 3 * 120 }}"><x-card.post :$post /></li>
                @endforeach
            </ul>
            {{ $posts->links('partials.pagination') }}
        @endif
    </div>
</section>
@endsection
