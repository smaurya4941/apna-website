{{-- Closing call to action. The buttons go in the slot. --}}
@props(['title', 'text' => null])

<section class="on-primary border-b border-white/10 bg-navy-lines py-14 text-white sm:py-16" aria-labelledby="cta-title">
    <div class="container-site flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <h2 id="cta-title" class="heading-2 text-white">{{ $title }}</h2>
            @if ($text)
                <p class="mt-3 text-lg">{{ $text }}</p>
            @endif
        </div>
        <div class="flex shrink-0 flex-col gap-3 sm:flex-row">{{ $slot }}</div>
    </div>
</section>
