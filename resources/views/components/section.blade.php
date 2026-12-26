{{-- One page section: background, width, spacing and heading. "more" is an optional [label => url] link. "split" puts the heading beside the content on wide screens. --}}
@props(['id', 'title', 'intro' => null, 'soft' => false, 'more' => [], 'split' => false])

<section id="{{ $id }}" aria-labelledby="{{ $id }}-title" {{ $attributes->class(['section', 'bg-slate-50' => $soft, 'bg-white' => ! $soft]) }}>
    <div class="container-site {{ $split ? 'lg:grid lg:grid-cols-[1fr_2fr] lg:gap-12' : '' }}">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-x-8 gap-y-4 {{ $split ? 'content-start lg:mb-0' : 'lg:mb-12' }}">
            <div class="max-w-2xl">
                <h2 id="{{ $id }}-title" class="heading-2">{{ $title }}</h2>
                @if ($intro)
                    <p class="lead mt-3">{{ $intro }}</p>
                @endif
            </div>
            @foreach ($more as $label => $url)
                <a href="{{ $url }}" class="text-link py-1">{{ $label }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
            @endforeach
        </div>
        <div>{{ $slot }}</div>
    </div>
</section>
