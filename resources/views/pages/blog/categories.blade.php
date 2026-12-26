{{-- Links to the blog categories that have posts. $current is the open category, or null for all posts. --}}
@if ($popularCategories->isNotEmpty())
    <nav aria-label="Blog categories" class="mt-8 flex flex-wrap gap-2.5">
        <x-button :href="route('blog.index')" :variant="$current ? 'secondary' : 'primary'" small :aria-current="$current ? null : 'page'">All posts</x-button>
        @foreach ($popularCategories as $category)
            <x-button :href="route('blog.category', $category->slug)" :variant="$category->is($current) ? 'primary' : 'secondary'" small :aria-current="$category->is($current) ? 'page' : null">{{ $category->name }}</x-button>
        @endforeach
    </nav>
@endif
