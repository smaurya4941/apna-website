@extends('layouts.admin')

@section('title', 'Team')

@section('content')
    <x-admin.header title="Team" text="The people on the public Team page. Drag them, or use the arrows, to change the order.">
        <a href="{{ route('team') }}" target="_blank" rel="noopener" class="admin-button-light">View page</a>
        <a href="{{ route('admin.team.create') }}" class="admin-button">Add member</a>
    </x-admin.header>

    @if ($members->isEmpty())
        <x-admin.empty>No team members yet.</x-admin.empty>
    @else
        <x-admin.sortable :url="route('admin.team.reorder')">
            @foreach ($members as $member)
                <x-admin.sortable-row
                    :id="$member->id"
                    :title="$member->name"
                    :published="$member->is_published"
                    :edit="route('admin.team.edit', $member)"
                    :publish="route('admin.team.publish', $member)"
                    :destroy="route('admin.team.destroy', $member)"
                    :confirm="'Remove '.$member->name.' from the team? The photo and bio are deleted too.'"
                >
                    <x-slot:media><x-avatar :url="$member->photo_url" :initials="$member->initials()" class="h-11 w-11" /></x-slot:media>
                    @if ($member->designation)
                        <span>{{ $member->designation }}</span>
                    @endif
                    @php $missing = array_keys(array_filter(['designation' => ! $member->designation, 'photo' => ! $member->photo, 'bio' => ! $member->bio])); @endphp
                    @if ($missing)
                        <x-admin.badge color="amber">Missing: {{ implode(', ', $missing) }}</x-admin.badge>
                    @endif
                </x-admin.sortable-row>
            @endforeach
        </x-admin.sortable>
    @endif
@endsection
