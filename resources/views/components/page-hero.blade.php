{{-- Photo at the top of an inner page, with a centred title and path. "image" is a file in public/images. "crumbs" is a [label => url] list.
     With heading="p" the main heading is further down the page; "shown" is a short name for the path. --}}
@props(['title', 'image', 'crumbs' => ['Home' => route('home')], 'current' => null, 'heading' => 'h1', 'shown' => null])

<div class="on-primary shell relative isolate overflow-hidden rounded-panel bg-dark text-center text-white">
    <img src="{{ asset('images/'.$image) }}" alt="" width="1600" height="620" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-dark/75"></div>
    <div class="container-site flex min-h-[260px] flex-col items-center justify-center py-16 lg:min-h-[380px]">
        <{{ $heading }} class="text-balance font-heading text-[clamp(2.25rem,1.5rem+2.8vw,4rem)] font-medium leading-[1.15]">{{ $title }}</{{ $heading }}>
        <x-breadcrumbs :$crumbs :current="$current ?? $title" :$shown inverse class="mt-4" />
    </div>
</div>
