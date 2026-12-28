{{-- Blog post card. The title link covers the whole card; only the category has its own link. --}}
@props(['post', 'heading' => 'h2'])

<div class="group relative flex h-full flex-col rounded-panel bg-white shadow-[0_4px_64px_rgba(11,31,58,0.09)]">
    <div class="aspect-[376/315] shrink-0 overflow-hidden rounded-panel bg-soft">
        <x-image :path="$post->picture()" sizes="(min-width: 1280px) 400px, (min-width: 640px) 50vw, 100vw" width="1200" height="1005" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
    </div>
    <div class="flex flex-1 flex-col px-5 pb-[30px] pt-7">
        <p class="flex flex-wrap items-center gap-x-5 gap-y-1 text-ink">
            @if ($post->category)
                <a href="{{ route('blog.category', $post->category->slug) }}" class="relative z-10 flex items-center gap-2.5 py-1 transition-colors hover:text-primary"><x-icon name="tag" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->category->name }}</a>
            @endif
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}" class="flex items-center gap-2.5 py-1"><x-icon name="calendar" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->published_at->format('j M Y') }}</time>
            @endif
        </p>
        <{{ $heading }} class="mb-5 mt-3 text-lg font-medium leading-[1.55] text-dark xl:text-[1.375rem]">
            <a href="{{ route('blog.show', $post->slug) }}" class="transition-colors after:absolute after:inset-0 after:rounded-panel group-hover:text-primary">{{ $post->title }}</a>
        </{{ $heading }}>
        <p class="mt-auto flex items-center justify-between gap-4 border-t border-slate-200 pt-5">
            <span aria-hidden="true" class="flex items-center gap-2 font-medium text-dark transition-colors group-hover:text-primary">Read Details <x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem] -rotate-45 transition-transform duration-300 group-hover:rotate-0" /></span>
            <span class="flex items-center gap-2 text-ink"><x-icon name="clock" class="h-[1.125rem] w-[1.125rem] text-primary" />{{ $post->readingMinutes() }} min read</span>
        </p>
    </div>
</div>
