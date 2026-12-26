@props(['service'])

<a href="{{ route('services.show', $service) }}" class="group flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-primary hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
    <span class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
    </span>
    <h3 class="text-xl font-bold text-dark transition-colors group-hover:text-primary">{{ $service->title }}</h3>
    <span class="mt-2 flex-1 leading-relaxed text-slate-600">{{ $service->summary }}</span>
    <span class="mt-5 font-semibold text-primary" aria-hidden="true">Learn more &rarr;</span>
</a>
