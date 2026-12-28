@php
    // An icon and the result for each phase of Service::STANDARD_PROCESS, in the same order.
    $extras = [
        ['M8 10h8m-8 4h5m-9 6 1.500-4.500A8.500 8.500 0 1 1 9 19.500z', 'Agreed scope and cost'],
        ['m4 20 1-4L16.500 4.500a2.100 2.100 0 0 1 3 3L8 19zm10.500-13.500 3 3', 'Screens you have reviewed'],
        ['m8 8-4 4 4 4m8-8 4 4-4 4M13.500 5l-3 14', 'A tested, working product'],
        ['M12 15 9 12c1-4 4-8 11-8 0 7-4 10-8 11zm-3-3H5l2.500-4H11m1 7v4l4-2.500V13M5.500 15.500C4 17 4 20 4 20s3 0 4.500-1.500', 'A live product with support'],
    ];
@endphp

<section id="how-we-work" aria-labelledby="how-we-work-title" class="pb-20 pt-20 lg:pb-[120px] lg:pt-[115px]">
    <div class="container-site">
        <x-section-title id="how-we-work-title" label="How we work" title="Four clear phases, from first call to launch" center class="mx-auto max-w-3xl" />

        {{-- Phones and tablets: a timeline down the left side. Wide screens: four columns joined by a line. --}}
        <ol class="mt-14 grid gap-8 xl:grid-cols-4 xl:gap-6">
            @foreach (\App\Models\Service::STANDARD_PROCESS as $step)
                @php [$icon, $result] = $extras[$loop->index]; @endphp
                <li data-reveal data-delay="{{ $loop->index * 150 }}" class="group relative flex gap-5 sm:gap-8 xl:flex-col xl:gap-8">
                    @unless ($loop->last)
                        <span class="absolute left-7 top-14 h-[calc(100%-1.5rem)] w-0.5 bg-accent/40 xl:left-14 xl:top-7 xl:h-0.5 xl:w-[calc(100%-2rem)]" aria-hidden="true"></span>
                    @endunless
                    <span class="relative flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-accent font-heading text-xl font-bold text-dark" aria-hidden="true">0{{ $loop->iteration }}</span>

                    <div class="flex min-w-0 flex-1 flex-col rounded-panel bg-soft p-6 transition-colors duration-300 group-hover:bg-dark group-hover:text-white sm:p-[30px]">
                        <div class="flex items-center justify-between gap-4">
                            <p class="font-heading text-base font-bold uppercase text-primary transition-colors duration-300 group-hover:text-accent">Phase {{ $loop->iteration }}</p>
                            <span class="flex h-[60px] w-[60px] items-center justify-center rounded-[20px] bg-white text-primary">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"></path></svg>
                            </span>
                        </div>
                        <h3 class="mt-5 text-2xl font-medium text-dark transition-colors duration-300 group-hover:text-white">{{ $step['title'] }}</h3>
                        <p class="mb-7 mt-3 leading-relaxed">{{ $step['text'] }}</p>
                        <p class="mt-auto flex items-start gap-3 border-t border-slate-400/40 pt-5 font-semibold">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-dark"><x-icon name="check" class="h-3 w-3" /></span>
                            {{ $result }}
                        </p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
