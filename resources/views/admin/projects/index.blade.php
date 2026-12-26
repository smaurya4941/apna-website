@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
    <x-admin.header title="Projects" text="Case studies on the Portfolio page, in this order. The homepage shows the first three marked for it.">
        <a href="{{ route('admin.projects.create') }}" class="admin-button">Add project</a>
    </x-admin.header>

    @if ($projects->isEmpty())
        <x-admin.empty>No projects yet.</x-admin.empty>
    @else
        <x-admin.sortable :url="route('admin.projects.reorder')">
            @foreach ($projects as $project)
                <x-admin.sortable-row
                    :id="$project->id"
                    :title="$project->title"
                    :published="$project->is_published"
                    :edit="route('admin.projects.edit', $project)"
                    :publish="route('admin.projects.publish', $project)"
                    :destroy="route('admin.projects.destroy', $project)"
                    :view="$project->is_published ? route('portfolio.details', $project) : null"
                    :confirm="'Delete '.$project->title.' and its screenshots? To take it off the website for now, hide it instead.'"
                >
                    <x-slot:media><img src="{{ $project->cover_url }}" alt="" loading="lazy" class="h-11 w-16 shrink-0 rounded-md bg-gray-100 object-cover"></x-slot:media>
                    @if ($project->industry)
                        <span>{{ $project->industry->name }}</span>
                    @endif
                    @if ($project->is_featured)
                        <x-admin.badge color="blue">Homepage</x-admin.badge>
                    @endif
                    @php $missing = array_keys(array_filter(['problem' => ! $project->problem, 'solution' => ! $project->solution, 'screenshots' => ! $project->images_count])); @endphp
                    @if ($missing)
                        <x-admin.badge color="amber">Missing: {{ implode(', ', $missing) }}</x-admin.badge>
                    @endif
                </x-admin.sortable-row>
            @endforeach
        </x-admin.sortable>
    @endif
@endsection
