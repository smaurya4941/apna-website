{{-- Path to the current page, for visitors and for Google. "crumbs" is a [label => url] list of the pages above it. --}}
@props(['crumbs', 'current', 'inverse' => false])

<nav aria-label="Breadcrumb" {{ $attributes->class(['mb-6' => ! $inverse]) }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 {{ $inverse ? 'justify-center text-lg text-white' : 'text-sm text-ink' }}">
        @foreach ($crumbs as $label => $url)
            <li><a href="{{ $url }}" class="underline-offset-4 {{ $inverse ? 'hover:text-accent' : 'hover:text-primary' }} hover:underline">{{ $label }}</a></li>
            <li aria-hidden="true">@if ($inverse)<x-icon name="arrow-right" class="h-4 w-4" />@else/@endif</li>
        @endforeach
        <li class="font-medium {{ $inverse ? 'text-accent' : 'text-dark' }}" aria-current="page">{{ $current }}</li>
    </ol>
</nav>

@push('schema')
    <x-json-ld :data="\App\Support\StructuredData::breadcrumbs($crumbs, $current)" />
@endpush
