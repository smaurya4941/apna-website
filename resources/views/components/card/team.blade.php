{{-- Team card: large photo, or the initials when there is no photo yet.
     The homepage and About link to the member on the Team page. There, "profile" makes the card the target of that link and adds the bio. --}}
@props(['member', 'profile' => false])

<div @if ($profile) id="{{ $member->slug }}" @endif class="h-full scroll-mt-32 rounded-[20px] bg-soft p-2.5">
    <{{ $profile ? 'div' : 'a' }} @unless ($profile) href="{{ route('team') }}#{{ $member->slug }}" @endunless class="group block">
        <span class="flex items-center justify-center overflow-hidden rounded-[20px] bg-navy-lines {{ $profile ? 'aspect-[256/221]' : 'aspect-square' }}">
            @if ($member->photo_url)
                <img src="{{ $member->photo_url }}" alt="{{ $profile ? 'Photo of '.$member->name : '' }}" width="480" height="480" loading="lazy" decoding="async" class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
            @else
                <span aria-hidden="true" class="font-heading text-6xl font-medium text-accent">{{ $member->initials() }}</span>
            @endif
        </span>
        <h3 class="px-2.5 pt-5 text-2xl font-medium text-dark {{ $profile ? '' : 'transition-colors group-hover:text-primary' }}">{{ $member->name }}</h3>
    </{{ $profile ? 'div' : 'a' }}>
    <div class="px-2.5 pb-4">
        @if ($member->designation)
            <p class="mt-1 text-ink">{{ $member->designation }}</p>
        @endif
        @if ($profile && $member->bio)
            <p class="mt-3 leading-relaxed text-ink">{!! nl2br(e($member->bio)) !!}</p>
        @endif
        <x-social-links :links="$member->social_links ?? []" :owner="$member->name" circle="h-11 w-11 border-slate-300 text-ink" class="mt-5 gap-2.5" />
    </div>
</div>
