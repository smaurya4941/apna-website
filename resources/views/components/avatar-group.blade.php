{{-- Overlapping team photos. --}}
@props(['members'])

<span class="flex shrink-0">
    @foreach ($members as $member)
        <x-avatar :url="$member->photo_url" :initials="$member->initials()" class="-ml-4 h-14 w-14 border-2 border-white text-base first:ml-0 max-sm:h-12 max-sm:w-12" />
    @endforeach
</span>
