@props(['service'])

<a href="{{ route('services.show', $service) }}" class="group flex h-full flex-col rounded-panel bg-white p-[30px] transition-colors duration-300 hover:bg-dark">
    <span class="mb-6 flex h-[60px] w-[60px] items-center justify-center rounded-[20px] bg-primary-soft text-primary">
        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
    </span>
    <h3 class="text-xl font-medium leading-[1.5] text-dark transition-colors duration-300 group-hover:text-white">{{ $service->title }}</h3>
    <span class="mb-7 mt-3 leading-relaxed transition-colors duration-300 group-hover:text-white/75">{{ $service->summary }}</span>
    <span class="mt-auto flex h-10 w-10 items-center justify-center rounded-[10px] bg-soft text-dark transition-colors duration-300 group-hover:bg-accent" aria-hidden="true"><x-icon name="arrow-right" class="h-4 w-4 -rotate-45" /></span>
</a>
