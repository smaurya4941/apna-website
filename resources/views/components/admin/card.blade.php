@props(['title' => null, 'text' => null])

<section {{ $attributes->merge(['class' => 'rounded-xl border border-gray-200 bg-white shadow-sm']) }}>
    @if ($title)
        <header class="border-b border-gray-100 px-5 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-gray-900">{{ $title }}</h2>
            @if ($text)
                <p class="mt-1 text-sm text-gray-500">{{ $text }}</p>
            @endif
        </header>
    @endif
    <div class="space-y-5 p-5 sm:p-6">{{ $slot }}</div>
</section>
