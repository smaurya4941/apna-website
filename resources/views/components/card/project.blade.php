{{-- Load "industry" and, to list them, "technologies" before using this card. --}}
@props(['project', 'heading' => 'h3'])

<a href="{{ route('portfolio.details', $project) }}" class="card card-link group flex h-full flex-col overflow-hidden">
    <span class="block aspect-[16/10] overflow-hidden border-b border-slate-200 bg-slate-100">
        @if ($project->cover_url)
            <x-image :path="$project->cover_image" sizes="(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw" width="640" height="400" class="h-full w-full object-cover" />
        @endif
    </span>
    <div class="flex flex-1 flex-col p-6">
        @if ($project->industry)
            <span class="mb-1.5 text-sm font-medium text-slate-600">{{ $project->industry->name }}</span>
        @endif
        <{{ $heading }} class="heading-3 text-xl group-hover:text-primary">{{ $project->title }}</{{ $heading }}>
        <span class="mt-2 leading-relaxed text-slate-600">{{ $project->summary }}</span>
        @if ($project->relationLoaded('technologies') && $project->technologies->isNotEmpty())
            <span class="mt-auto pt-5 text-sm text-slate-600"><span class="sr-only">Technologies: </span>{{ $project->technologies->pluck('name')->join(', ') }}</span>
        @endif
    </div>
</a>
