@if ($industries->isNotEmpty())
<section id="industries" aria-labelledby="industries-title" class="pt-20 lg:pt-[110px]">
    <div class="container-site grid gap-14 xl:grid-cols-[13fr_15fr] xl:gap-8">
        <div data-reveal class="mx-auto w-full max-w-[540px] space-y-7 md:relative md:h-[560px] md:space-y-0 xl:mx-0">
            <img src="{{ asset('images/home/industries-main.webp') }}" alt="" width="700" height="740" loading="lazy" decoding="async" class="w-[88%] rounded-panel object-cover md:absolute md:right-0 md:top-0 md:h-[370px] md:w-[350px]">
            <img src="{{ asset('images/home/industries-code.webp') }}" alt="" width="620" height="720" loading="lazy" decoding="async" class="aspect-[310/355] w-[82%] rounded-panel border-[6px] border-white object-cover [clip-path:polygon(0_0,78%_0,100%_22%,100%_100%,0_100%)] md:absolute md:bottom-0 md:left-0 md:h-[355px] md:w-[312px]">
            <img src="{{ asset('images/home/industries-desk.webp') }}" alt="" width="440" height="280" loading="lazy" decoding="async" class="w-[58%] rounded-panel rounded-tl-none object-cover md:absolute md:bottom-0 md:right-0 md:h-[140px] md:w-[212px]">
            @if ($members->isNotEmpty())
                <div class="flex w-fit items-center gap-3 rounded-[15px] bg-white px-4 sm:px-5 py-7 shadow-[0_6px_25px_rgba(11,31,58,0.12)] md:absolute md:left-0 md:top-[45px]">
                    <x-avatar-group :$members />
                    <p><strong class="block font-heading text-2xl font-medium leading-tight text-dark">{{ $members->count() }}</strong> People on your side</p>
                </div>
            @endif
        </div>

        <div>
            <x-section-title id="industries-title" label="Industries we help" title="Software shaped by the way your industry works" />
            <p data-reveal class="mt-5 leading-relaxed text-ink">A school, a shop and a clinic do not work the same way, so they should not get the same software. These are the fields we have already built for.</p>
            <dl data-reveal data-delay="100" class="mt-9 grid gap-6 md:grid-cols-2">
                @foreach (array_filter(['Industries in our project work' => $industries->count(), 'Technologies we build with' => $technologyCount]) as $label => $count)
                    <div class="flex flex-col-reverse justify-end rounded-panel bg-soft px-[30px] pb-6 pt-4">
                        <dt class="max-w-[12rem] font-heading text-xl font-medium leading-[1.5] text-dark">{{ $label }}</dt>
                        <dd data-count class="font-heading text-4xl font-medium leading-[1.25] text-primary">{{ $count }}</dd>
                    </div>
                @endforeach
            </dl>
            <ul data-reveal data-delay="200" class="mt-10 grid gap-x-6 gap-y-3 text-dark md:grid-cols-2">
                @foreach ($industries as $industry)
                    <li class="flex items-center gap-3">
                        <svg class="h-3 w-3 shrink-0 text-accent" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m1.500 1.500 2.500 2.500m6.500-2.500L8 4M1.500 10.500 4 8m6.500 2.500L8 8" /></svg>
                        {{ $industry->name }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
@endif
