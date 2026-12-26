@if ($testimonials->isNotEmpty())
<x-section id="testimonials" title="What clients say" :more="['All reviews' => route('testimonials.index')]">
    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($testimonials as $testimonial)
            <li><x-card.testimonial :$testimonial /></li>
        @endforeach
    </ul>
</x-section>
@endif
