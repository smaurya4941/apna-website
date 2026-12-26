@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->searchDescription())
@section('share_image', $post->og_image ?: $post->featured_image ?: '')
@section('og_type', 'article')

@push('meta')
    <meta property="article:published_time" content="{{ ($post->published_at ?? $post->created_at)->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
@endpush

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::article($post)" />
@endpush

@section('content')
<article>
    <div class="border-b border-slate-200 bg-slate-50 py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-5 sm:px-6">
            <x-breadcrumbs :crumbs="['Home' => route('home'), 'Blog' => route('blog.index')] + ($post->category ? [$post->category->name => route('blog.category', $post->category->slug)] : [])" :current="$post->title" />
            <h1 class="heading-1">{{ $post->title }}</h1>
            <p class="mt-5 text-slate-600">
                By {{ $post->authorName() ?? config('company.name') }}@if ($post->published_at), <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>@endif
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-12 sm:px-6 sm:py-16">
        @if ($post->featured_image)
            <x-image :path="$post->featured_image" eager sizes="(min-width: 768px) 720px, 100vw" width="768" height="432" class="mb-10 aspect-video w-full rounded-xl border border-slate-200 object-cover" />
        @endif
        <div class="article">
            {!! $post->safe_content !!}
        </div>
    </div>
</article>

@if ($relatedPosts->isNotEmpty())
    <x-section id="read-next" title="Read next" soft :more="['All posts' => route('blog.index')]">
        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($relatedPosts as $related)
                <li><x-card.post :post="$related" heading="h3" /></li>
            @endforeach
        </ul>
    </x-section>
@endif

<x-cta title="Need help with this?" text="Tell us what you are working on and we will suggest a clear next step.">
    <x-button :href="route('contact')" variant="inverse">Talk to Us</x-button>
</x-cta>
@endsection
