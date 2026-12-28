{{-- Green label with a line, and the section heading. "id" goes on the heading, for aria-labelledby. --}}
@props(['id', 'label', 'title', 'inverse' => false, 'center' => false])

<div {{ $attributes->class(['text-center' => $center]) }}>
    <p data-reveal="down" class="eyebrow {{ $inverse ? '!text-accent' : '' }}">{{ $label }}</p>
    <h2 id="{{ $id }}" data-split class="title-lg mt-3 {{ $inverse ? '!text-white' : '' }}">{{ $title }}</h2>
</div>
