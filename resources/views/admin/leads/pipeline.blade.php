@extends('layouts.admin')

@section('title', 'Pipeline')

@section('content')
    <x-admin.header title="Pipeline" text="All leads by status.">
        <a href="{{ route('admin.leads.index') }}" class="admin-button-light">List view</a>
    </x-admin.header>

    {{-- Focusable, so that keyboard users can scroll sideways. --}}
    <div class="flex h-[calc(100vh-220px)] min-h-[24rem] gap-5 overflow-x-auto pb-4" tabindex="0" role="region" aria-label="Leads by status">
        @foreach (\App\Models\Lead::STATUSES as $status)
            @php $stage = $leads->get($status, collect()); @endphp
            <section class="flex w-72 shrink-0 flex-col rounded-xl border border-gray-200 bg-gray-100">
                <header class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
                    <h2 class="text-sm font-semibold text-gray-800">{{ $status }}</h2>
                    <span class="rounded-full bg-white px-2 py-0.5 text-xs font-bold text-gray-600">{{ $stage->count() }}</span>
                </header>
                <div class="flex-1 space-y-3 overflow-y-auto p-3">
                    @forelse ($stage as $lead)
                        <a href="{{ route('admin.leads.show', $lead) }}" class="block rounded-lg border border-gray-200 bg-white p-4 shadow-sm transition-shadow hover:shadow-md">
                            <span class="flex items-start justify-between gap-2">
                                <span class="truncate font-medium text-gray-900">{{ $lead->name }}</span>
                                <x-admin.priority :priority="$lead->priority" />
                            </span>
                            <span class="mt-1 block truncate text-sm text-gray-500">{{ $lead->company ?? $lead->project_type ?? 'No details' }}</span>
                            <span class="mt-3 flex justify-between gap-2 border-t border-gray-100 pt-3 text-xs text-gray-500">
                                <span class="truncate">{{ $lead->assignee?->name ?? 'Not assigned' }}</span>
                                <span class="shrink-0">{{ $lead->created_at->diffForHumans(short: true) }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">No leads</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection
