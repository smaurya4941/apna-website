@if ($technologies->isNotEmpty())
<section aria-labelledby="technologies-title" class="border-b border-slate-200 bg-white py-8">
    <div class="container-site flex flex-col gap-4 lg:flex-row lg:items-center lg:gap-10">
        <h2 id="technologies-title" class="shrink-0 font-medium text-slate-600">Technologies in our projects</h2>
        <ul class="flex flex-wrap gap-x-8 gap-y-2 text-lg font-semibold text-dark">
            @foreach ($technologies as $technology)
                <li>{{ $technology->name }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif
