@props(['href', 'active' => false, 'icon'])

<a href="{{ $href }}" @if ($active) aria-current="page" @endif class="flex items-center rounded-lg px-4 py-2.5 transition-colors hover:bg-slate-800 hover:text-white {{ $active ? 'bg-slate-800 text-white' : 'text-slate-300' }}">
    <svg class="mr-3 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path></svg>
    {{ $slot }}
</a>
