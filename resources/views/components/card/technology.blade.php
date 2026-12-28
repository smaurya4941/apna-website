{{-- One area of work and the tools we use for it. --}}
@props(['area', 'tools', 'dark' => false])

<div data-reveal {{ $attributes->class(['flex-1 rounded-panel p-7 sm:p-[30px]', 'bg-dark text-white' => $dark, 'bg-white' => ! $dark]) }}>
    <h3 class="text-xl font-medium {{ $dark ? 'text-white' : 'text-dark' }}">{{ $area }}</h3>
    <ul class="mt-5 flex flex-wrap gap-2">
        @foreach ($tools as $tool)
            <li class="rounded-full px-4 py-1.5 text-[0.9375rem] font-medium {{ $dark ? 'bg-white/10' : 'bg-soft text-dark' }}">{{ $tool }}</li>
        @endforeach
    </ul>
</div>
