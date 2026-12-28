{{-- Photo at the top of an inner page, with a centred title and path. "image" is a file in public/images. "crumbs" is a [label => url] list. --}}
@props(['title', 'image', 'crumbs' => ['Home' => route('home')], 'current' => null])

<div class="on-primary shell relative isolate overflow-hidden rounded-panel bg-dark text-center text-white">
    <img src="{{ asset('images/'.$image) }}" alt="" width="1600" height="620" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-dark/75"></div>
    <div class="container-site flex min-h-[260px] flex-col items-center justify-center py-16 lg:min-h-[380px]">
        <h1 class="text-balance text-[clamp(2.25rem,1.5rem+2.8vw,4rem)] font-medium leading-[1.15]">{{ $title }}</h1>
        <x-breadcrumbs :$crumbs :current="$current ?? $title" inverse class="mt-4" />
    </div>
</div>
