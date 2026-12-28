{{-- Wide photo with a round badge in the place of a video button. Change the link when there is a company video. --}}
@props(['href' => route('portfolio')])

<div {{ $attributes->class('on-primary relative isolate flex items-center justify-center overflow-hidden bg-dark') }}>
    <img src="{{ asset('images/about/office.webp') }}" alt="" width="1800" height="760" loading="lazy" decoding="async" class="absolute inset-0 -z-20 h-full w-full object-cover">
    <div class="absolute inset-0 -z-10 bg-dark/40"></div>
    <a href="{{ $href }}" aria-label="See our work" class="group relative flex h-[150px] w-[150px] items-center justify-center rounded-full border border-white/20 bg-dark/60 text-white backdrop-blur-md transition-colors duration-300 hover:bg-primary">
        <svg class="absolute inset-0 motion-safe:animate-[spin_16s_linear_infinite]" viewBox="0 0 150 150" aria-hidden="true">
            <defs><path id="badge-circle" d="M75 75m-55 0a55 55 0 1 1 110 0a55 55 0 1 1-110 0" /></defs>
            <text fill="currentColor" class="font-heading" font-size="15" font-weight="500"><textPath href="#badge-circle" textLength="338">SEE OUR WORK • REAL PROJECTS •</textPath></text>
        </svg>
        <x-icon name="arrow-right" class="h-8 w-8 transition-transform duration-300 group-hover:-rotate-45" />
    </a>
</div>
