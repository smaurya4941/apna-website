@extends('layouts.admin')

@section('title', $showSpam ? 'Spam' : 'Leads')

@section('content')
    <x-admin.header :title="$showSpam ? 'Spam' : 'Leads'" :text="$showSpam ? 'Enquiries that look like advertising or came from a program. Check now and then for real customers. Deleted after '.\App\Models\Lead::SPAM_DAYS.' days.' : 'Enquiries from the website.'">
        @if ($showSpam)
            <a href="{{ route('admin.leads.index') }}" class="admin-button-light">Back to leads</a>
        @else
            <a href="{{ route('admin.leads.index', ['spam' => 1]) }}" class="admin-button-light">Spam ({{ $spamCount }})</a>
            <a href="{{ route('admin.leads.pipeline') }}" class="admin-button-light">Pipeline view</a>
        @endif
    </x-admin.header>

    <form action="{{ route('admin.leads.index') }}" method="GET" class="mb-6 grid gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-6">
        @if ($showSpam)
            <input type="hidden" name="spam" value="1">
        @endif
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search" aria-label="Search by name, email, company or phone" class="admin-input sm:col-span-2 xl:col-span-1">
        <select name="status" aria-label="Status" class="admin-input">
            <option value="">All statuses</option>
            @foreach (\App\Models\Lead::STATUSES as $status)
                <option @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <select name="assigned" aria-label="Assigned to" class="admin-input">
            <option value="">Everyone</option>
            <option value="me" @selected(($filters['assigned'] ?? '') === 'me')>Assigned to me</option>
            <option value="none" @selected(($filters['assigned'] ?? '') === 'none')>Not assigned</option>
            @foreach ($team as $id => $name)
                <option value="{{ $id }}" @selected(($filters['assigned'] ?? '') === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
        <select name="project_type" aria-label="Service" class="admin-input">
            <option value="">All services</option>
            @foreach ($projectTypes as $option)
                <option @selected(($filters['project_type'] ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <select name="budget" aria-label="Budget" class="admin-input">
            <option value="">All budgets</option>
            @foreach ($budgets as $option)
                <option @selected(($filters['budget'] ?? '') === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <div class="flex gap-3">
            <button type="submit" class="admin-button flex-1">Filter</button>
            @if ($filters !== [])
                <a href="{{ route('admin.leads.index', $showSpam ? ['spam' => 1] : []) }}" class="admin-button-light">Clear</a>
            @endif
        </div>
    </form>

    @if ($leads->isEmpty())
        <x-admin.empty>{{ $filters !== [] ? 'No results. Try other filters.' : ($showSpam ? 'No spam.' : 'No enquiries yet.') }}</x-admin.empty>
    @else
        <ul class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @foreach ($leads as $lead)
                <li class="relative grid gap-x-6 gap-y-2 px-4 py-4 hover:bg-gray-50 sm:px-6 md:grid-cols-[minmax(0,2fr)_minmax(0,1.5fr)_minmax(0,1.2fr)_auto] md:items-center">
                    <div class="min-w-0">
                        {{-- The link covers the whole row. --}}
                        <a href="{{ route('admin.leads.show', $lead) }}" class="font-semibold text-gray-900 after:absolute after:inset-0">{{ $lead->name }}</a>
                        <p class="truncate text-sm text-gray-500">{{ collect([$lead->email, $lead->company])->filter()->join(' · ') }}</p>
                    </div>
                    <div class="min-w-0 text-sm">
                        <p class="truncate text-gray-900">{{ $lead->project_type ?? 'Service not chosen' }}</p>
                        <p class="truncate text-gray-500">{{ $showSpam ? $lead->spam_reason : ($lead->budget ?? 'No budget given') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-admin.lead-status :status="$lead->status" />
                        <x-admin.priority :priority="$lead->priority" />
                    </div>
                    <div class="text-sm text-gray-500 md:text-right">
                        <p>{{ $lead->created_at->forStaff()->format('d M Y') }}</p>
                        <p class="{{ $lead->assignee ? '' : 'text-amber-700' }}">{{ $lead->assignee?->name ?? 'Not assigned' }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-6">{{ $leads->links() }}</div>
    @endif
@endsection
