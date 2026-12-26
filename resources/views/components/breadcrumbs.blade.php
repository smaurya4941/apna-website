{{-- Path to the current page, for visitors and for Google. "crumbs" is a [label => url] list of the pages above it. --}}
@props(['crumbs', 'current'])

<nav aria-label="Breadcrumb" class="mb-6">
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-600">
        @foreach ($crumbs as $label => $url)
            <li><a href="{{ $url }}" class="underline-offset-4 hover:text-primary hover:underline">{{ $label }}</a></li>
            <li aria-hidden="true">/</li>
        @endforeach
        <li class="font-medium text-dark" aria-current="page">{{ $current }}</li>
    </ol>
</nav>

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::breadcrumbs($crumbs, $current)" />
@endpush
