{{-- "contained" keeps the slider inside the page width, with two narrow cards and a wide one. --}}
@php $contained ??= false; @endphp
@if ($projects->isNotEmpty())
<section id="work" aria-labelledby="work-title" class="overflow-hidden pt-20 lg:pt-[110px] {{ $contained ? 'pb-20 lg:pb-[120px]' : '' }}">
    <div class="container-site flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">
        <x-section-title id="work-title" label="Our projects" title="Featured projects we’re proud to share" class="max-w-xl" />
        <p data-reveal class="lg:pb-2"><x-button :href="route('portfolio')">View All Projects <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
    </div>
    <div data-reveal class="mt-10 lg:mt-14 {{ $contained ? 'container-site' : 'px-4 md:px-0' }}">
        <x-slider id="project-slider" label="Featured projects" :class="$contained ? 'md:[&>li]:w-[300px] md:[&>li:nth-child(3n)]:w-[556px]' : 'md:[&>li]:w-[min(630px,72vw)]'">
            @foreach ($projects as $project)
                <li>
                    <x-card.project-slide :$project />
                </li>
            @endforeach
        </x-slider>
    </div>
</section>
@endif
