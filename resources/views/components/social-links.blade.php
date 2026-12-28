{{--
    Facebook, X, LinkedIn and YouTube always show; other networks only with an address.
    An icon without an address in Company settings is not a link yet. "circle" holds the colours of each icon.
--}}
@props(['circle'])

@php
    $networks = ['facebook' => 'Facebook', 'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'];
    $networks += array_intersect_key(\App\Models\TeamMember::NETWORKS, config('company.social'));
    $circle = 'flex items-center justify-center rounded-full border transition-colors hover:border-accent hover:bg-accent hover:text-dark '.$circle;
@endphp

<ul {{ $attributes->class('flex flex-wrap') }}>
    @foreach ($networks as $network => $label)
        <li>
            @if ($profileUrl = config('company.social.'.$network))
                <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" class="{{ $circle }}"><x-social-icon :$network class="h-[1.125rem] w-[1.125rem]" /></a>
            @else
                <span title="{{ $label }}" class="{{ $circle }}"><x-social-icon :$network class="h-[1.125rem] w-[1.125rem]" /></span>
            @endif
        </li>
    @endforeach
</ul>
