<section aria-labelledby="cta-title" class="on-primary bg-navy-lines py-16 text-white lg:py-24">
    <div class="container-site flex flex-col items-center gap-10 text-center xl:flex-row xl:justify-between xl:text-left">
        <h2 id="cta-title" data-split class="max-w-xl text-balance text-xl font-medium leading-[1.4] md:text-4xl md:leading-[1.28]">Your business needs more than just another website</h2>
        <div data-reveal class="flex flex-col items-center gap-5 md:flex-row md:text-left">
            @if ($members->isNotEmpty())
                <x-avatar-group :$members />
            @endif
            <p>
                <strong class="block font-heading text-2xl font-medium">Talk to the people who build it</strong>
                <a href="{{ config('company.phone_url') }}" class="mt-1 inline-block text-white/80 underline-offset-4 hover:text-accent hover:underline">Call {{ config('company.phone') }}</a>
            </p>
        </div>
    </div>
</section>
