{{-- Photo with a white panel over its lower edge, for the Work page. Load "industry" first. The industry opens the list of its projects. --}}
@props(['project'])

<div class="group relative flex h-full flex-col">
    {{-- The title is the link for keyboards and screen readers, so the photo is skipped there. --}}
    <a href="{{ route('portfolio.details', $project) }}" tabindex="-1" aria-hidden="true" class="block aspect-[322/357] overflow-hidden rounded-panel bg-navy-lines">
        @if ($project->cover_url)
            <x-image :path="$project->cover_image" sizes="(min-width: 1280px) 25vw, (min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" width="600" height="665" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
        @endif
    </a>
    <div class="relative mx-4 -mt-[100px] flex flex-1 flex-col rounded-panel bg-white px-5 pb-6 pt-5 text-center shadow-[0_10px_30px_rgba(11,31,58,0.1)] sm:mx-6 xl:px-7">
        @if ($project->industry)
            <a href="{{ route('portfolio', ['industry' => $project->industry->slug]) }}" class="relative z-10 mx-auto px-2 py-1 transition-colors hover:text-primary hover:underline">{{ $project->industry->name }}</a>
        @endif
        <h3 class="mb-4 text-lg font-medium leading-snug text-dark"><a href="{{ route('portfolio.details', $project) }}" class="transition-colors after:absolute after:inset-0 group-hover:text-primary">{{ $project->title }}</a></h3>
        <span aria-hidden="true" class="mt-auto flex items-center justify-center gap-2 border-t border-slate-200 pt-4 font-medium text-dark">View Details <x-icon name="arrow-right" class="h-4 w-4 -rotate-45 transition-transform duration-300 group-hover:rotate-0" /></span>
    </div>
</div>
