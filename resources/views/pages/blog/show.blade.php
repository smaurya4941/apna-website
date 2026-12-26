@extends('layouts.app')

@section('title', $post->meta_title ?? $post->title)
@section('meta_description', $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 150))
@if ($shareImage = \App\Support\Media::url($post->og_image ?? $post->featured_image))
    @section('og_image', $shareImage)
@endif

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BlogPosting",
  "mainEntityOfPage": {
    "@@type": "WebPage",
    "@@id": "{{ route('blog.show', $post->slug) }}"
  },
  "headline": "{{ $post->title }}",
  "description": "{{ $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 150) }}",
  "image": "{{ $post->featured_image ? \App\Support\Media::url($post->featured_image) : asset('logo.png') }}",  
  "author": {
    "@@type": "Person",
    "name": "{{ $post->author->name ?? 'Admin' }}"
  },  
  "publisher": {
    "@@type": "Organization",
    "name": "{{ config('company.name') }}",
    "logo": {
      "@@type": "ImageObject",
      "url": "{{ asset('logo.png') }}"
    }
  },
  "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}"
}
</script>
@endpush

@section('content')
<article>
    <div class="border-b border-slate-200 bg-slate-50 py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-5 sm:px-6">
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-600">
                    <li><a href="{{ route('blog.index') }}" class="underline-offset-4 hover:text-primary hover:underline">Blog</a></li>
                    @if ($post->category)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ route('blog.category', $post->category->slug) }}" class="underline-offset-4 hover:text-primary hover:underline">{{ $post->category->name }}</a></li>
                    @endif
                </ol>
            </nav>
            <h1 class="heading-1">{{ $post->title }}</h1>
            <p class="mt-5 text-slate-600">
                By {{ $post->author->name ?? config('company.name') }}@if ($post->published_at), <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>@endif
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-12 sm:px-6 sm:py-16">
        @if ($post->featured_image)
            <img src="{{ \App\Support\Media::url($post->featured_image) }}" alt="" width="768" height="432" class="mb-10 aspect-video w-full rounded-xl border border-slate-200 object-cover">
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
