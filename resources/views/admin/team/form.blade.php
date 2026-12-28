@extends('layouts.admin')

@section('title', $member->exists ? 'Edit '.$member->name : 'Add team member')

@section('content')
    <x-admin.header :title="$member->exists ? 'Edit '.$member->name : 'Add team member'" :back="route('admin.team.index')" back-label="Back to team" />

    <x-admin.form :action="$member->exists ? route('admin.team.update', $member) : route('admin.team.store')" :method="$member->exists ? 'PUT' : 'POST'" :cancel="route('admin.team.index')">
        <x-admin.card title="Details">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Name" :value="$member->name" required maxlength="100" />
                <x-admin.input name="designation" label="Designation" :value="$member->designation" maxlength="100" hint="Not shown on the website while empty." />
            </div>
            <x-admin.textarea name="bio" label="Short bio" :value="$member->bio" rows="5" maxlength="600" hint="Two or three sentences, up to 600 characters." />
        </x-admin.card>

        <x-admin.card title="Profile links" text="Full addresses, starting with https://. Facebook, X, LinkedIn and YouTube icons always show on the website, and open the profile once its address is saved. The others show only with an address.">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (\App\Models\TeamMember::NETWORKS as $network => $label)
                    <x-admin.input type="url" name="social_links[{{ $network }}]" :$label :value="$member->social_links[$network] ?? null" placeholder="https://" maxlength="255" />
                @endforeach
            </div>
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Photo">
                <x-admin.image name="photo" label="Photo" :url="$member->photo_url" round hint="A square photo works best. JPG, PNG or WebP, up to 5 MB." />
                @if ($member->photo)
                    <x-admin.toggle name="remove_photo" label="Remove the current photo" hint="Initials are shown instead." />
                @endif
            </x-admin.card>
            <x-admin.card title="Visibility">
                <x-admin.toggle name="is_published" label="Show on the website" :checked="$member->is_published" />
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
