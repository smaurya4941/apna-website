@if ($services->isNotEmpty())
<section id="services" aria-labelledby="services-title" class="on-primary bg-navy-lines pb-20 pt-20 lg:pb-[120px] lg:pt-[110px]">
    <x-section-title id="services-title" label="What we do" title="Everything your business needs to work and grow online" center inverse class="mx-auto max-w-3xl px-5" />

    <div data-reveal class="mt-12 px-4 lg:mt-14 lg:px-[30px] 2xl:px-24">
        <x-slider id="service-slider" label="Services" class="md:[--per-view:2] xl:[--per-view:3] min-[1450px]:[--per-view:4]">
            @foreach ($services as $service)
                <li>
                    <a href="{{ route('services.show', $service) }}" class="group flex h-full flex-col rounded-panel bg-white px-5 py-[30px] text-ink sm:px-[30px]">
                        <span class="flex h-[60px] w-[60px] items-center justify-center rounded-[20px] bg-soft text-dark transition-colors duration-300 group-hover:bg-primary-soft group-hover:text-primary">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
                        </span>
                        <h3 class="mt-[30px] border-t border-slate-300 pt-[30px] text-xl font-medium leading-[1.5] text-dark transition-colors group-hover:text-primary">{{ $service->title }}</h3>
                        <span class="mb-6 mt-4 line-clamp-3 leading-relaxed">{{ $service->summary }}</span>
                        @php $picture = 'images/home/service-'.$service->slug.'.webp'; @endphp
                        <img src="{{ asset(is_file(public_path($picture)) ? $picture : 'images/home/service-default.webp') }}" alt="" width="720" height="380" loading="lazy" decoding="async" class="mt-auto aspect-[380/200] w-full rounded-panel object-cover">
                    </a>
                </li>
            @endforeach
        </x-slider>
    </div>
    <p data-reveal class="mt-10 text-center"><x-button :href="route('services.index')">View All Services <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
</section>
@endif
