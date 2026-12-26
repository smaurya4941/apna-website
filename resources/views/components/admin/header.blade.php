@props(['title', 'text' => null, 'back' => null, 'backLabel' => 'Back'])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        @if ($back)
            <a href="{{ $back }}" class="mb-2 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">&larr; {{ $backLabel }}</a>
        @endif
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $title }}</h1>
        @if ($text)
            <p class="mt-1 max-w-2xl text-gray-500">{{ $text }}</p>
        @endif
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex shrink-0 flex-wrap gap-3">{{ $slot }}</div>
    @endif
</div>
