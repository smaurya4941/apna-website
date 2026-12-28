{{-- Search box of the blog. $search is the current search, if there is one. --}}
<form action="{{ route('blog.index') }}" method="GET" role="search" class="relative">
    <label for="blog-search" class="sr-only">Search the blog</label>
    <input id="blog-search" type="search" name="search" value="{{ $search ?? '' }}" required maxlength="100" placeholder="Enter keyword" class="block h-14 w-full rounded-full border-transparent bg-white pl-6 pr-16 text-base text-dark shadow-[0_6px_25px_rgba(11,31,58,0.1)] placeholder:text-slate-500 focus:border-primary focus:ring-1 focus:ring-primary [&::-webkit-search-cancel-button]:hidden">
    <button type="submit" aria-label="Search" class="absolute right-0 top-0 flex h-14 w-14 items-center justify-center rounded-full bg-accent text-dark transition-colors hover:bg-primary hover:text-white"><x-icon name="search" class="h-5 w-5" /></button>
</form>
