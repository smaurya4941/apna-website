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

@php
    $address = \App\Support\Seo::canonical();
    // Plain links, so no social network follows visitors on this page.
    $share = [
        'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($address)],
        'x' => ['X (Twitter)', 'https://twitter.com/intent/tweet?url='.rawurlencode($address).'&text='.rawurlencode($post->title)],
        'linkedin' => ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url='.rawurlencode($address)],
        'whatsapp' => ['WhatsApp', 'https://wa.me/?text='.rawurlencode($post->title.' '.$address)],
    ];
    $topics = $post->topics() ?: array_filter([$post->category?->name]);
@endphp

@section('content')
{{-- The article title is the main heading of the page, so the photo header is not a heading here. --}}
<x-page-hero title="Blog Details" heading="p" image="page-blog.webp" :current="$post->title" shown="Blog Details"
    :crumbs="['Home' => route('home'), 'Blog' => route('blog.index')] + ($post->category ? [$post->category->name => route('blog.category', $post->category->slug)] : [])" />

<div class="container-site grid gap-x-6 gap-y-16 py-20 lg:py-[120px] xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
    <div class="min-w-0">
        <article>
            <x-image :path="$post->picture()" eager sizes="(min-width: 1280px) 800px, 100vw" width="1200" height="1005" class="aspect-[776/397] w-full rounded-panel object-cover" />
            <p class="mt-[30px] flex flex-wrap items-center gap-x-4 gap-y-2 sm:gap-x-5">
                <span class="flex items-center gap-2.5"><x-icon name="user" class="h-[1.125rem] w-[1.125rem] text-primary" />By {{ $post->authorName() ?? config('company.name') }}</span>
                @if ($post->category)
                    <span aria-hidden="true" class="text-accent">|</span>
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="flex items-center gap-2.5 py-1 transition-colors hover:text-primary"><x-icon name="tag" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->category->name }}</a>
                @endif
                @if ($post->published_at)
                    <span aria-hidden="true" class="text-accent">|</span>
                    <time datetime="{{ $post->published_at->toDateString() }}" class="flex items-center gap-2.5"><x-icon name="calendar" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->published_at->format('j M Y') }}</time>
                @endif
                <span aria-hidden="true" class="text-accent">|</span>
                <span class="flex items-center gap-2.5"><x-icon name="clock" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->readingMinutes() }} min read</span>
            </p>
            <h1 class="mb-5 mt-3 text-balance text-[1.375rem] font-medium leading-[1.55] text-dark md:text-4xl md:leading-[1.39]">{{ $post->title }}</h1>
            <div class="article">
                {!! $post->safe_content !!}
            </div>
            <footer class="mt-12 flex flex-col items-center justify-between gap-x-8 gap-y-5 border-y border-slate-200 py-[30px] md:flex-row md:px-[30px]">
                @if ($topics)
                    <div class="flex flex-wrap items-center gap-x-1.5 gap-y-2.5">
                        <h2 class="mr-2 text-xl font-medium text-dark">Tag:</h2>
                        @foreach ($topics as $topic)
                            <a href="{{ route('blog.index', ['search' => $topic]) }}" class="flex min-h-[2.5rem] items-center rounded-full border border-slate-300 px-5 transition-colors hover:border-accent hover:bg-accent hover:text-dark">{{ $topic }}</a>
                        @endforeach
                    </div>
                @endif
                <div class="flex items-center gap-1.5">
                    <h2 class="mr-2 text-xl font-medium text-dark">Share:</h2>
                    @foreach ($share as $network => [$label, $url])
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="Share on {{ $label }}" class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-300 text-ink transition-colors hover:border-accent hover:bg-accent hover:text-dark">
                            @if ($network === 'whatsapp')<x-icon name="whatsapp" class="h-4 w-4" />@else<x-social-icon :$network class="h-4 w-4" />@endif
                        </a>
                    @endforeach
                </div>
            </footer>
        </article>

        @if ($relatedPosts->isNotEmpty())
            <section aria-labelledby="related-title" class="mt-[70px]">
                <h2 id="related-title" class="text-2xl font-medium text-dark md:text-3xl">Related Articles</h2>
                <ul class="mt-[30px]">
                    @foreach ($relatedPosts as $related)
                        <li data-reveal class="group relative flex flex-col gap-x-[30px] gap-y-5 border-b border-slate-200 py-[30px] sm:flex-row md:px-[30px]">
                            <x-image :path="$related->picture()" sizes="85px" width="85" height="85" class="h-[85px] w-[85px] shrink-0 rounded-full object-cover" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-4">
                                    <h3 class="text-lg font-medium leading-snug text-dark"><a href="{{ route('blog.show', $related->slug) }}" class="transition-colors after:absolute after:inset-0 group-hover:text-primary">{{ $related->title }}</a></h3>
                                    <span aria-hidden="true" class="flex shrink-0 items-center gap-2 font-medium text-primary">Read <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-300 group-hover:-rotate-45" /></span>
                                </div>
                                @if ($related->published_at)
                                    <time datetime="{{ $related->published_at->toDateString() }}" class="mt-1 block text-sm font-medium">{{ $related->published_at->format('j M Y') }}</time>
                                @endif
                                <p class="mt-3 line-clamp-3 leading-relaxed">{{ $related->excerpt ?: $related->searchDescription() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section id="ask" aria-labelledby="ask-title" class="mt-20">
            <h2 id="ask-title" class="text-2xl font-medium text-dark md:text-3xl">Ask Us a Question</h2>
            <p class="mb-[30px] mt-3 leading-relaxed">Your question goes to our team and is not published here. We answer by email.</p>
            <x-form-status />
            <form action="{{ route('contact.submit') }}" method="POST" x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false" class="space-y-[30px]">
                @csrf
                <x-form.guard />
                <input type="hidden" name="article" value="{{ $post->slug }}">
                <div class="grid gap-x-6 gap-y-[30px] md:grid-cols-2">
                    <x-form.input name="name" label="Name" required autocomplete="name" maxlength="255" bare class="h-14" />
                    <x-form.input name="email" label="Email" type="email" required autocomplete="email" maxlength="255" bare class="h-14" />
                </div>
                <x-form.textarea name="message" label="Message" required maxlength="5000" rows="6" bare class="!rounded-panel !px-[30px] !py-6" />
                <x-form.privacy-note />
                <x-button type="submit" class="w-full" ::disabled="sending"><span x-text="sending ? 'Sending…' : 'Send Question'">Send Question</span></x-button>
            </form>
        </section>
    </div>

    @include('pages.blog.sidebar')
</div>
@endsection
