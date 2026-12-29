{{-- Privacy policy and terms: photo header and a narrow page of text. "updated" is the date of the last change to the text (YYYY-MM-DD). --}}
@props(['title', 'intro', 'updated'])

<article>
    <x-page-hero :$title image="page-legal.webp" />

    <div class="mx-auto max-w-4xl px-5 py-20 sm:px-6 lg:py-[120px]">
        <div class="rounded-panel bg-soft px-6 py-7 sm:p-[30px]">
            <p class="text-pretty font-heading text-xl font-medium leading-relaxed text-dark">{{ $intro }}</p>
            <p class="mt-3 flex items-center gap-2.5"><x-icon name="calendar" class="h-5 w-5 text-primary" /><span>Last updated: <time datetime="{{ $updated }}">{{ \Illuminate\Support\Carbon::parse($updated)->format('j F Y') }}</time></span></p>
        </div>
        <div class="article mt-10">
            {{ $slot }}
        </div>
    </div>
</article>
