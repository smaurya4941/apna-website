{{-- Top of every inner page. "crumbs" is a [label => url] list of the pages above this one. --}}
@props(['title', 'intro' => null, 'crumbs' => [], 'current' => null])

<div class="border-b border-slate-200 bg-slate-50 py-12 sm:py-16 lg:py-20">
    <div class="container-site">
        @if ($crumbs)
            <x-breadcrumbs :$crumbs :current="$current ?? $title" />
        @endif
        <div class="max-w-3xl">
            <h1 class="heading-1">{{ $title }}</h1>
            @if ($intro)
                <p class="lead mt-5">{{ $intro }}</p>
            @endif
        </div>
        {{ $slot }}
    </div>
</div>
