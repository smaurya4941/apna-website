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
        <x-social-links :links="$member->social_links ?? []" :owner="$member->name" circle="h-11 w-11 border-slate-300 text-ink" class="mt-5 gap-2.5" />
    </div>
</div>
