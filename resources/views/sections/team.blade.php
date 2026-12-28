@if ($members->isNotEmpty())
<section id="team" aria-labelledby="team-title" class="pb-20 pt-20 lg:pb-[120px] lg:pt-[115px]">
    <div class="container-site">
        <x-section-title id="team-title" label="Our team" title="Meet the people you will work with" center class="mx-auto max-w-2xl" />
        <ul class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($members as $member)
                <li data-reveal data-delay="{{ $loop->index * 120 }}"><x-card.team :$member /></li>
            @endforeach
        </ul>
    </div>
</section>
@endif
