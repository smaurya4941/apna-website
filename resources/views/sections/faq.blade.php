@if ($faqs->isNotEmpty())
<section id="faq" aria-labelledby="faq-title" class="py-20 lg:py-[115px]">
    <div class="container-site grid gap-10 lg:grid-cols-[2fr_3fr] lg:gap-16">
        <x-section-title id="faq-title" label="Good to know" title="Frequently asked questions" />
        <div data-reveal><x-faq-list :$faqs /></div>
    </div>
</section>
@endif
