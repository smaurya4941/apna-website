@if ($posts->isNotEmpty())
<section id="blog" aria-labelledby="blog-title" class="pb-20 pt-20 lg:pb-[100px]">
    <div class="container-site">
        <x-section-title id="blog-title" label="Latest blog" title="Latest news and articles" center class="mx-auto max-w-2xl" />
        <ul class="mt-12 grid gap-x-6 gap-y-12 md:grid-cols-2 lg:mt-14">
            @foreach ($posts as $post)
                <li data-reveal data-delay="{{ $loop->index * 150 }}" class="flex flex-col items-start">
                    <a href="{{ route('blog.show', $post->slug) }}" tabindex="-1" aria-hidden="true" class="group block aspect-[576/400] w-full overflow-hidden rounded-panel bg-soft">
                        {{-- Posts without a picture get one of ours. --}}
                        <x-image :path="$post->featured_image ?: 'images/home/article-'.($loop->index % 2 + 1).'.webp'" sizes="(min-width: 768px) 600px, 100vw" width="1000" height="694" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    </a>
                    <p class="mt-5 flex flex-wrap items-center gap-x-4 text-ink">
                        @if ($post->category)
                            <span>{{ $post->category->name }}</span><span aria-hidden="true">|</span>
                        @endif
                        <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j F Y') }}</time>
                    </p>
                    <h3 class="mb-7 mt-3 text-xl font-medium leading-[1.4] lg:text-3xl lg:leading-[1.33]"><a href="{{ route('blog.show', $post->slug) }}" class="text-dark transition-colors hover:text-primary">{{ $post->title }}</a></h3>
                    <x-button :href="route('blog.show', $post->slug)" class="mt-auto" :aria-label="'Read more: '.$post->title">Read More <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
