@props([
    'inverse' => false,
    'tagline' => false,
])

{{-- "inverse" is the white and green logo for navy backgrounds. The files are in public/images. --}}
<span {{ $attributes->merge(['class' => 'inline-flex flex-col']) }}>
    @if (config('company.name') === config('company.logo_name'))
        <img src="{{ asset('images/logo'.($inverse ? '-inverse' : '').'.svg') }}" alt="{{ config('company.name') }}" width="2126" height="332" class="h-7 w-auto max-w-none sm:h-8 xl:h-9">
    @else
        <span class="inline-flex items-center gap-2.5">
            <img src="{{ asset('images/logo-mark'.($inverse ? '-inverse' : '').'.svg') }}" alt="" width="942" height="580" class="h-7 w-auto shrink-0 sm:h-8">
            <span class="whitespace-nowrap text-lg font-extrabold leading-none tracking-tight sm:text-xl {{ $inverse ? 'text-white' : 'text-slate-900' }}">{{ config('company.name') }}</span>
        </span>
    @endif
    @if ($tagline)
        <span class="mt-2 whitespace-nowrap text-xs font-medium leading-none {{ $inverse ? 'text-slate-300' : 'text-slate-500' }}">{{ config('company.tagline') }}</span>
    @endif
</span>
