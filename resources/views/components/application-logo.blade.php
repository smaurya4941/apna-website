@props([
    'inverse' => false,
    'tagline' => false,
])

{{-- Temporary logo: a neutral code mark plus the company name, so a rename needs no new artwork. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="h-9 w-9 shrink-0 sm:h-10 sm:w-10" viewBox="0 0 64 64" fill="none" aria-hidden="true">
        <rect width="64" height="64" rx="16" fill="#10b981" />
        <path d="M25 21 14 32l11 11M39 21l11 11-11 11" stroke="#0b1f3a" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <span class="flex flex-col">
        <span class="whitespace-nowrap text-lg font-extrabold leading-none tracking-tight sm:text-xl {{ $inverse ? 'text-white' : 'text-slate-900' }}">{{ config('company.name') }}</span>
        @if ($tagline)
            <span class="mt-1 whitespace-nowrap text-[11px] font-medium leading-none {{ $inverse ? 'text-slate-400' : 'text-slate-500' }}">{{ config('company.tagline') }}</span>
        @endif
    </span>
</span>
