{{-- Homepage team card: large photo, or the initials when there is no photo yet. --}}
@props(['member'])

<div class="h-full rounded-[20px] bg-soft p-2.5">
    <a href="{{ route('team') }}#{{ $member->slug }}" class="group block" >
        <span class="flex aspect-square items-center justify-center overflow-hidden rounded-[20px] bg-navy-lines">
            @if ($member->photo_url)
                <img src="{{ $member->photo_url }}" alt="" width="480" height="480" loading="lazy" decoding="async" class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
            @else
                <span aria-hidden="true" class="font-heading text-6xl font-medium text-accent">{{ $member->initials() }}</span>
            @endif
        </span>
        <h3 class="px-2.5 pt-5 text-2xl font-medium text-dark transition-colors group-hover:text-primary">{{ $member->name }}</h3>
    </a>
    <div class="px-2.5 pb-4">
        @if ($member->designation)
            <p class="mt-1 text-ink">{{ $member->designation }}</p>
        @endif
        @if ($member->social_links)
            <ul class="mt-4 flex flex-wrap gap-1.5">
                @foreach (array_intersect_key(\App\Models\TeamMember::NETWORKS, $member->social_links) as $network => $label)
                    <li>
                        <a href="{{ $member->social_links[$network] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }}: {{ $label }}" class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-300 text-dark transition-colors hover:border-accent hover:bg-accent">
                            <x-social-icon :$network class="h-3.5 w-3.5" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
