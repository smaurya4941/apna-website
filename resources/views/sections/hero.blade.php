<section class="shell relative isolate overflow-hidden rounded-panel bg-dark text-white" aria-labelledby="hero-title">
    <picture>
        <source media="(max-width: 767px)" srcset="{{ asset('images/home/hero-small.webp') }}">
        <img src="{{ asset('images/home/hero.webp') }}" alt="" width="1600" height="1000" fetchpriority="high" class="absolute inset-0 -z-20 h-full w-full -scale-x-100 object-cover">
    </picture>
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-dark via-dark/80 to-dark/60 lg:via-dark/70 lg:to-dark/25"></div>

    <div class="flex lg:min-h-[min(54rem,max(40rem,calc(100svh-188px)))] flex-col px-5 py-14 text-center md:px-10 lg:px-[30px] lg:py-16 lg:text-left xl:px-14 2xl:px-24 2xl:py-20">
        <div class="order-2 mx-auto mt-10 w-full max-w-[340px] rounded-[20px] border border-white/10 bg-dark/40 p-7 text-left backdrop-blur-lg lg:order-1 lg:mr-0 lg:mt-4">
            <div class="flex items-center justify-between gap-4">
                <p>
                    <span class="block">Response time</span>
                    <strong class="mt-1 block font-heading text-2xl font-medium">Within 24 hours</strong>
                </p>
                <svg class="h-16 w-16 shrink-0" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <circle cx="32" cy="32" r="24" stroke="#fff" stroke-opacity=".25" stroke-width="13" />
                    <circle cx="32" cy="32" r="24" class="stroke-accent" stroke-width="13" stroke-dasharray="122 151" transform="rotate(-90 32 32)" />
                    <text x="32" y="36.5" fill="#fff" font-size="13" font-weight="700" text-anchor="middle">24h</text>
                </svg>
            </div>
            <p class="mt-5 font-semibold">You talk directly to the people who plan and build your project.</p>
        </div>

        <div class="order-1 grid items-end gap-x-12 gap-y-6 lg:order-2 lg:mt-auto lg:grid-cols-12 lg:pt-14">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-3 font-heading text-base font-bold uppercase text-accent md:text-xl">
                    <span class="relative h-0.5 w-12 bg-accent after:absolute after:-right-1 after:-top-[3px] after:h-2 after:w-2 after:rounded-full after:bg-accent md:w-20" aria-hidden="true"></span>
                    Empower your business
                </p>
                <h1 id="hero-title" class="mt-3 text-balance text-[clamp(2.25rem,1.3rem+3.2vw,4.25rem)] font-medium leading-[1.12]">Websites, apps and software built around your business</h1>
            </div>
            <div class="mx-auto max-w-[520px] lg:col-span-5 lg:mr-0">
                <p class="text-pretty leading-relaxed">We plan, build and support the digital tools that startups, schools and growing businesses use every day, and help customers find them.</p>
                <div class="mt-7 flex flex-wrap justify-center gap-3 lg:justify-start">
                    <x-button :href="route('estimator')">Get a Quote <x-icon name="arrow-right" class="btn-arrow" /></x-button>
                    <x-button :href="route('portfolio')" variant="outline-inverse">See Our Work</x-button>
                </div>
            </div>
        </div>
    </div>
</section>
