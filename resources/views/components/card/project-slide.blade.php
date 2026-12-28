{{-- Photo card for the project sliders. Load "industry" and "technologies" first. "titled" always shows the project name. --}}
@props(['project', 'titled' => false])

<a href="{{ route('portfolio.details', $project) }}" class="group relative block h-[380px] overflow-hidden rounded-panel bg-navy-lines sm:h-[430px] xl:h-[480px]">
    @if ($project->cover_url)
        <x-image :path="$project->cover_image" sizes="(min-width: 768px) 630px, 100vw" width="630" height="480" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
    @endif
    {{-- Shown on hover and keyboard focus. Touch screens have no hover, so it is always visible there. --}}
    <div class="{{ $titled ? '' : 'project-hover' }} absolute inset-0 flex items-end bg-gradient-to-t from-dark via-dark/70 to-dark/0 p-7 text-white xl:px-10">
        <div class="{{ $titled ? '' : 'project-text' }} block w-full max-w-[340px]">
            <span class="text-sm text-accent">{{ collect([$project->industry?->name, ...$project->technologies->take(2)->pluck('name')])->filter()->join(', ') }}</span>
            <h3 class="mt-1 border-b border-white/70 pb-3 text-2xl font-medium">{{ $project->title }}</h3>
            <span class="mt-3 inline-flex items-center gap-2.5 font-heading font-bold">View details <x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem]" /></span>
        </div>
    </div>
</a>
