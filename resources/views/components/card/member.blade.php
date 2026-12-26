{{-- "brief" shows the photo, name and designation only. "heading" keeps the heading order right. --}}
@props(['member', 'brief' => false, 'heading' => 'h2'])

<div @unless ($brief) id="{{ $member->slug }}" @endunless class="card flex h-full scroll-mt-28 {{ $brief ? 'items-center gap-4 p-5' : 'flex-col p-6' }}">
    <x-avatar :url="$member->photo_url" :initials="$member->initials()" :alt="'Photo of '.$member->name" :class="$brief ? 'h-16 w-16 text-xl' : 'h-28 w-28 text-3xl'" />
    <div class="{{ $brief ? 'min-w-0' : 'mt-5 flex flex-1 flex-col' }}">
        <{{ $heading }} class="heading-3">{{ $member->name }}</{{ $heading }}>
        @if ($member->designation)
            <p class="mt-0.5 text-slate-600">{{ $member->designation }}</p>
        @endif
        @unless ($brief)
            @if ($member->bio)
                <p class="mt-3 leading-relaxed text-slate-600">{!! nl2br(e($member->bio)) !!}</p>
            @endif
            @if ($member->social_links)
                <ul class="-ml-2.5 mt-auto flex flex-wrap pt-4">
                    @foreach (array_intersect_key(\App\Models\TeamMember::NETWORKS, $member->social_links) as $network => $label)
                        <li>
                            <a href="{{ $member->social_links[$network] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $member->name }}: {{ $label }}" class="flex h-11 w-11 items-center justify-center rounded-lg text-slate-600 hover:text-primary">
                                <x-social-icon :$network class="h-5 w-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        @endunless
    </div>
</div>
