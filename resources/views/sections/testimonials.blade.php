@if ($testimonials->isNotEmpty())
<section id="testimonials" aria-labelledby="testimonials-title" class="shell rounded-panel bg-soft py-16 lg:py-[100px]">
    <div class="container-site">
        <x-section-title id="testimonials-title" label="Client reviews" title="What clients say about working with us" center class="mx-auto max-w-2xl" />
        <ul class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <li data-reveal data-delay="{{ $loop->index * 120 }}"><x-card.testimonial :$testimonial /></li>
            @endforeach
        </ul>
        <p data-reveal class="mt-10 text-center"><x-button :href="route('testimonials.index')">All Reviews <x-icon name="arrow-right" class="btn-arrow" /></x-button></p>
    </div>
</section>
@endif
