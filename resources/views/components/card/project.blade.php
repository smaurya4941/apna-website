@props(['project'])

<a href="{{ route('portfolio.details', $project) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-shadow hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
    <span class="block h-48 overflow-hidden bg-slate-100">
        @if ($project->cover_url)
            <img src="{{ $project->cover_url }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-105">
        @endif
    </span>
    <span class="flex flex-1 flex-col p-6">
        @if ($project->industry)
            <span class="mb-2 text-xs font-bold uppercase tracking-wider text-primary">{{ $project->industry->name }}</span>
        @endif
        <h3 class="text-xl font-bold text-dark transition-colors group-hover:text-primary">{{ $project->title }}</h3>
        <span class="mt-2 text-slate-600">{{ $project->summary }}</span>
    </span>
</a>
