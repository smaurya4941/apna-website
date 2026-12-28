<section id="about" aria-labelledby="about-title" class="pt-20 lg:pt-[120px]">
    <div class="container-site grid gap-14 xl:grid-cols-2 xl:gap-12">
        <div data-reveal class="flex flex-col items-center md:block">
            <img src="{{ asset('images/home/about.webp') }}" alt="" width="800" height="860" loading="lazy" decoding="async" class="aspect-[455/495] w-full rounded-panel object-cover md:ml-[95px] md:w-[calc(100%-95px)] xl:max-w-[455px]">
            @if ($projectCount || $serviceCount)
                <dl class="relative -mt-20 w-[222px] divide-y divide-white/20 rounded-[10px] bg-dark text-white md:-mt-[180px]">
                    @foreach (array_filter(['Projects in our portfolio' => $projectCount, 'Services under one roof' => $serviceCount]) as $label => $count)
                        <div class="flex flex-col-reverse px-9 pb-8 pt-6">
                            <dt class="mt-2 font-medium">{{ $label }}</dt>
                            <dd class="font-heading text-5xl font-medium"><span data-count>{{ $count }}</span>+</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        <div>
            <x-section-title id="about-title" label="About us" title="One team for your website, software and marketing" />
            <p data-reveal class="mt-5 border-b border-slate-300 pb-8 leading-relaxed text-ink">{{ config('company.name') }} works with startups, schools and growing businesses. We learn how you work first, then build the tools your team and customers will use every day.</p>
            <div data-reveal data-delay="100" class="mt-9 grid gap-7 md:grid-cols-2 md:gap-0 md:divide-x md:divide-slate-300">
                @foreach ([['Built to grow with you', 'M4 20h16M7 16v-4M12 16V8M17 16V4', 'md:pr-8'], ['Support after launch', 'M4 14v-2a8 8 0 0 1 16 0v2M4 14a2 2 0 0 1 2-2h1v6H6a2 2 0 0 1-2-2v-2zm16 0a2 2 0 0 0-2-2h-1v6h1a2 2 0 0 0 2-2v-2zm0 2c0 3-2 5-6 5', 'md:pl-8']] as [$title, $path, $space])
                    <div class="flex items-center gap-5 {{ $space }}">
                        <span class="icon-box"><svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"></path></svg></span>
                        <h3 class="max-w-[9rem] text-xl font-medium leading-[1.5] text-dark">{{ $title }}</h3>
                    </div>
                @endforeach
            </div>
            <ul data-reveal data-delay="200" class="mt-10 space-y-3.5 text-dark">
                @foreach (['Scope and cost agreed before any work starts.', 'You see progress at every stage, not only at the end.', 'Tested on real phones and computers before launch.'] as $point)
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-dark"><x-icon name="check" class="h-3 w-3" /></span>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
            <div data-reveal data-delay="300" class="mt-10">
                <x-button :href="route('about')">More About Us <x-icon name="arrow-right" class="btn-arrow" /></x-button>
            </div>
        </div>
    </div>
</section>
