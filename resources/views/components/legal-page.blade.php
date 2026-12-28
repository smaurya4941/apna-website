{{-- Privacy policy and terms: a narrow page of text. "updated" is the date of the last change to the text (YYYY-MM-DD). --}}
@props(['title', 'intro', 'updated'])

<article>
    <div class="border-b border-slate-200 bg-slate-50 py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-5 sm:px-6">
            <x-breadcrumbs :crumbs="['Home' => route('home')]" :current="$title" />
            <h1 class="heading-1">{{ $title }}</h1>
            <p class="lead mt-5">{{ $intro }}</p>
            <p class="mt-5 text-slate-600">Last updated: <time datetime="{{ $updated }}">{{ \Illuminate\Support\Carbon::parse($updated)->format('j F Y') }}</time></p>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-12 sm:px-6 sm:py-16">
        <div class="article">
            {{ $slot }}
        </div>
    </div>
</article>
