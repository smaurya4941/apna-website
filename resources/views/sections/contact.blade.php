{{-- The white form panel hangs over the bottom edge of the navy background on wide screens. --}}
<section id="contact" aria-labelledby="contact-title" class="bg-navy-lines pb-16 pt-20 lg:pt-[120px] xl:mb-[120px] xl:pb-0">
    <div class="container-site grid gap-12 xl:grid-cols-[7fr_5fr] xl:gap-8">
        <div class="on-primary text-white">
            <x-section-title id="contact-title" label="Free consultation" title="Tell us about your project" inverse />
            <p data-reveal class="mt-5 max-w-xl leading-relaxed">Send a few lines about what you need and we will suggest a clear next step. The first conversation is free.</p>
            <div class="mt-12 flex flex-wrap gap-x-14 gap-y-9 text-lg">
                <div data-reveal>
                    <span class="flex h-[60px] w-[60px] items-center justify-center rounded-full bg-white text-primary"><x-icon name="phone" class="h-6 w-6" /></span>
                    <p class="mt-6"><a href="{{ config('company.phone_url') }}" class="inline-block py-1 hover:text-accent">{{ config('company.phone') }}</a><br>
                        <a href="{{ config('company.email_url') }}" class="inline-block break-all py-1 hover:text-accent">{{ config('company.email') }}</a></p>
                </div>
                <div data-reveal data-delay="150">
                    <span class="flex h-[60px] w-[60px] items-center justify-center rounded-full bg-white text-primary"><x-icon name="pin" class="h-6 w-6" /></span>
                    <p class="mt-6 py-1">{{ config('company.address.locality') }},<br class="hidden sm:block"> {{ config('company.address.country') }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-panel bg-white px-5 pb-12 pt-10 shadow-[0_6px_25px_rgba(11,31,58,0.15)] sm:px-10 xl:-mb-[120px]">
            <h3 class="mb-6 text-2xl font-medium text-dark">Send us a message</h3>
            @include('partials.enquiry-form')
        </div>
    </div>
</section>
