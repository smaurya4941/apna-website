{{-- "brief" shows the photo, name and designation only. "heading" keeps the heading order right. --}}
@props(['member', 'brief' => false, 'heading' => 'h2'])

<div @unless ($brief) id="{{ $member->slug }}" @endunless class="card flex h-full scroll-mt-28 {{ $brief ? 'items-center gap-4 p-5' : 'flex-col p-6' }}">
    <x-avatar :url="$member->photo_url" :initials="$member->initials()" :alt="'Photo of '.$member->name" :class="$brief ? 'h-16 w-16 text-xl' : 'h-28 w-28 text-3xl'" />
    <div class="{{ $brief ? 'min-w-0' : 'mt-5 flex flex-1 flex-col' }}">
        <{{ $heading }} class="heading-3">{{ $member->name }}</{{ $heading }}>
        @if ($member->designation)
            <p class="mt-0.5 text-ink">{{ $member->designation }}</p>
        @endif
        @unless ($brief)
            @if ($member->bio)
                <p class="mt-3 leading-relaxed text-ink">{!! nl2br(e($member->bio)) !!}</p>
            @endif
            <x-social-links :links="$member->social_links ?? []" :owner="$member->name" circle="h-11 w-11 border-slate-300 text-ink" class="mt-auto gap-2.5 pt-5" />
        @endunless
    </div>
</div>
