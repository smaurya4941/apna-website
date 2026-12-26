{{-- Blog post card. "wide" puts the picture beside the text for the newest post. --}}
@props(['post', 'wide' => false, 'heading' => 'h2'])

<a href="{{ route('blog.show', $post->slug) }}" class="card card-link group grid h-full overflow-hidden {{ match (true) { ! $post->featured_image => '', $wide => 'lg:grid-cols-2', default => 'grid-rows-[auto_1fr]' } }}">
    @if ($post->featured_image)
        <span class="block aspect-[16/9] overflow-hidden bg-slate-100 {{ $wide ? 'lg:aspect-auto lg:min-h-[22rem]' : '' }}">
            <x-image :path="$post->featured_image" :eager="$wide" :sizes="$wide ? '(min-width: 1024px) 620px, 100vw' : '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw'" width="640" height="360" class="h-full w-full object-cover" />
        </span>
    @endif
    <div class="flex flex-col p-6 {{ $wide ? 'justify-center lg:p-10' : '' }}">
        @if ($post->category)
            <span class="mb-1.5 text-sm font-medium text-slate-600">{{ $post->category->name }}</span>
        @endif
        <{{ $heading }} class="{{ $wide ? 'heading-2' : 'heading-3 text-xl' }} group-hover:text-primary">{{ $post->title }}</{{ $heading }}>
        <span class="mt-3 line-clamp-3 max-w-2xl leading-relaxed text-slate-600">{{ $post->excerpt ?: $post->searchDescription() }}</span>
        @if ($post->published_at)
            <time datetime="{{ $post->published_at->toDateString() }}" class="text-sm text-slate-600 {{ $wide ? 'mt-6' : 'mt-auto pt-5' }}">{{ $post->published_at->format('j F Y') }}</time>
        @endif
    </div>
</a>
