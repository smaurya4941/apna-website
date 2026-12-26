@if ($serviceGroups->isNotEmpty())
<x-section id="services" title="What we do" intro="Your website, software and marketing from one team, so they work together." :more="['All services' => route('services.index')]">
    <div class="divide-y divide-slate-200 border-y border-slate-200">
        @foreach ($serviceGroups as $group)
            <div class="grid gap-5 py-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-5">
                    <h3 class="text-xl font-semibold text-dark">{{ $group->name }}</h3>
                    @if ($group->summary)
                        <p class="mt-2 max-w-md leading-relaxed text-slate-600">{{ $group->summary }}</p>
                    @endif
                </div>
                <ul class="grid content-start gap-x-8 sm:grid-cols-2 lg:col-span-7">
                    @foreach ($group->services as $service)
                        <li>
                            <a href="{{ route('services.show', $service) }}" class="group flex min-h-[3rem] items-center gap-3 font-medium text-dark hover:text-primary">
                                <svg class="h-5 w-5 shrink-0 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">{!! $service->icon ?? '<circle cx="12" cy="12" r="9" stroke-width="2"></circle>' !!}</svg>
                                <span class="underline-offset-4 group-hover:underline">{{ $service->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</x-section>
@endif
