{{--
    Facebook, X, LinkedIn and YouTube always show; other networks only with an address.
    An icon without an address is not a link yet. "circle" holds the size and colours of each icon.
    "links" (network => address) and "owner" are for a team member; without them the company profiles show.
--}}
@props(['circle', 'links' => null, 'owner' => null])

@php
    $links ??= config('company.social');
    $networks = ['facebook' => 'Facebook', 'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'];
    $networks += array_intersect_key(\App\Models\TeamMember::NETWORKS, $links);
    $circle = 'flex items-center justify-center rounded-full border transition-colors hover:border-accent hover:bg-accent hover:text-dark '.$circle;
@endphp

<ul {{ $attributes->class('flex flex-wrap') }}>
    @foreach ($networks as $network => $label)
        <li>
            @if ($profileUrl = $links[$network] ?? null)
                <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $owner ? $owner.': '.$label : $label }}" class="{{ $circle }}"><x-social-icon :$network class="h-[1.125rem] w-[1.125rem]" /></a>
            @else
                <span title="{{ $label }}" class="{{ $circle }}"><x-social-icon :$network class="h-[1.125rem] w-[1.125rem]" /></span>
            @endif
        </li>
    @endforeach
</ul>
