{{-- Beside an article: search, categories, recent posts and topics. --}}
<aside aria-label="More from the blog" class="space-y-[30px]">
    <div data-reveal class="rounded-panel bg-soft px-5 py-10 sm:px-[30px]">
        @include('pages.blog.search')
    </div>

    @if ($categories->isNotEmpty())
        <nav data-reveal aria-labelledby="categories-title" class="rounded-panel bg-soft px-5 py-10 sm:px-[30px]">
            <h2 id="categories-title" class="mb-6 text-2xl font-medium text-dark">Category</h2>
            <ul class="space-y-[15px]">
                @foreach ($categories as $category)
                    <li><a href="{{ route('blog.category', $category->slug) }}" class="group flex min-h-[3.5rem] items-center justify-between gap-3 rounded-panel border border-slate-200 bg-white px-6 py-3 transition-colors hover:border-accent hover:bg-accent hover:text-dark">{{ $category->name }} <x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem] transition-transform duration-300 group-hover:-rotate-45" /></a></li>
                @endforeach
            </ul>
        </nav>
    @endif

    @if ($recentPosts->isNotEmpty())
        <section data-reveal aria-labelledby="recent-title" class="rounded-panel bg-soft px-5 py-10 sm:px-10">
            <h2 id="recent-title" class="mb-6 text-2xl font-medium text-dark">Recent Posts</h2>
            <ul class="space-y-6">
                @foreach ($recentPosts as $recent)
                    <li class="group relative flex items-center gap-[15px]">
                        <x-image :path="$recent->picture()" sizes="100px" width="100" height="100" class="h-[100px] w-[100px] shrink-0 rounded-[20px] object-cover" />
                        <div class="min-w-0">
                            @if ($recent->published_at)
                                <time datetime="{{ $recent->published_at->toDateString() }}">{{ $recent->published_at->format('j M Y') }}</time>
                            @endif
                            <h3 class="mt-0.5 text-lg font-medium leading-7 text-dark"><a href="{{ route('blog.show', $recent->slug) }}" class="transition-colors after:absolute after:inset-0 after:rounded-[20px] group-hover:text-primary">{{ $recent->title }}</a></h3>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($popularTopics)
        <nav data-reveal aria-labelledby="topics-title" class="rounded-panel bg-soft px-5 py-10 sm:px-10">
            <h2 id="topics-title" class="mb-6 text-2xl font-medium text-dark">Popular Tags</h2>
            <ul class="flex flex-wrap gap-x-2 gap-y-4">
                @foreach ($popularTopics as $topic)
                    <li><a href="{{ route('blog.index', ['search' => $topic]) }}" class="flex min-h-[2.75rem] items-center rounded-[15px] bg-white px-5 text-sm font-medium text-ink shadow-[0_4px_20px_rgba(11,31,58,0.05)] transition-colors hover:bg-accent hover:text-dark">{{ $topic }}</a></li>
                @endforeach
            </ul>
        </nav>
    @endif
</aside>
