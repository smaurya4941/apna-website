@props(['service'])

<a href="{{ route('services.show', $service) }}" class="card card-link group flex h-full flex-col p-6">
    <svg class="h-7 w-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
    <h3 class="heading-3 mt-5 group-hover:text-primary">{{ $service->title }}</h3>
    <span class="mt-2 leading-relaxed text-slate-600">{{ $service->summary }}</span>
</a>
