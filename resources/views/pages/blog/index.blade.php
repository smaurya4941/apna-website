@extends('layouts.app')
@use('App\Support\Seo')

@section('title', Seo::paged($search === '' ? 'Blog: Web Development, Software and SEO' : 'Blog search: '.$search, $posts))
@section('meta_description', Seo::paged('Practical articles for business owners on websites, custom software, costs and SEO, written in plain language.', $posts))
@section('canonical', Seo::canonical($posts))
@if ($search !== '')
    @section('robots', 'noindex, follow')
@endif

@section('content')
@if ($search === '')
    <x-page-hero title="Our Blog" image="page-blog.webp" />
@else
    <x-page-hero title="Search Results" image="page-blog.webp" :crumbs="['Home' => route('home'), 'Blog' => route('blog.index')]" />
@endif

<section class="py-20 lg:py-[120px]" aria-label="Articles">
    <div class="container-site">
        @if ($search !== '')
            <div class="mx-auto mb-14 max-w-xl text-center">
                @include('pages.blog.search')
                <p class="lead mt-6 [overflow-wrap:anywhere]">{{ $posts->total() ?: 'No' }} {{ Str::plural('article', $posts->total()) }} found for “{{ $search }}”. <a href="{{ route('blog.index') }}" class="text-link">See all posts</a></p>
            </div>
        @elseif ($posts->isEmpty())
            <p class="lead text-center">Our first articles are coming soon.</p>
        @endif
        @if ($posts->isNotEmpty())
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
