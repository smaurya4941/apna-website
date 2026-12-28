@if ($technologies->isNotEmpty())
<section aria-labelledby="technologies-title" class="py-20 lg:pb-[120px] lg:pt-[105px]">
    <div data-reveal class="text-center">
        <h2 id="technologies-title" class="px-5 text-lg font-medium text-dark md:text-3xl">Technologies in our projects</h2>
        <span class="mt-5 inline-flex items-center gap-5" aria-hidden="true"><span class="h-px w-24 bg-slate-300 md:w-32"></span><span class="h-2 w-2 rounded-full bg-accent"></span><span class="h-px w-24 bg-slate-300 md:w-32"></span></span>
    </div>
    <div data-reveal data-delay="150" class="mt-9 px-4 lg:px-[90px]">
        <x-slider id="technology-slider" label="Technologies" class="[--per-view:2] md:[--per-view:3] xl:[--per-view:4] 2xl:[--per-view:6]">
            @foreach ($technologies as $technology)
                <li class="flex items-center justify-center gap-3 py-2 text-slate-600">
                    <svg class="h-8 w-8 shrink-0" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" aria-hidden="true"><path d="M16 3 27.5 9.5v13L16 29 4.500 22.500v-13z" /><path d="m13 12-4 4 4 4m6-8 4 4-4 4" stroke-linecap="round" /></svg>
                    <span class="font-heading text-xl font-bold md:text-2xl">{{ $technology->name }}</span>
                </li>
            @endforeach
        </x-slider>
    </div>
</section>
@endif
