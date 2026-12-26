<section class="border-b border-slate-200 bg-slate-50">
    <div class="container-site grid items-center gap-12 py-14 sm:py-20 lg:grid-cols-2 lg:gap-14 lg:py-24">
        <div>
            <h1 class="heading-1">Websites, apps and software built around your business</h1>
            <p class="lead mt-6 max-w-xl">We plan, build and support the digital tools that startups, schools and growing businesses use every day, and help customers find them.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <x-button :href="route('estimator')">Get a Quote</x-button>
                <x-button :href="route('portfolio')" variant="secondary">See Our Work</x-button>
            </div>
        </div>
        <x-hero-illustration class="mx-auto h-auto w-full max-w-xl lg:max-w-none" />
    </div>
</section>
