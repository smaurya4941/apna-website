{{-- Top of every inner page. "crumbs" is a [label => url] list of the pages above this one. --}}
@props(['title', 'intro' => null, 'crumbs' => [], 'current' => null])

<div class="border-b border-slate-200 bg-slate-50 py-12 sm:py-16 lg:py-20">
    <div class="container-site">
        @if ($crumbs)
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-600">
                    @foreach ($crumbs as $label => $url)
                        <li><a href="{{ $url }}" class="underline-offset-4 hover:text-primary hover:underline">{{ $label }}</a></li>
                        <li aria-hidden="true">/</li>
                    @endforeach
                    <li class="font-medium text-dark" aria-current="page">{{ $current ?? $title }}</li>
                </ol>
            </nav>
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
