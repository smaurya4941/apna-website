@extends('layouts.admin')

@section('title', $lead->name)

@section('content')
    <x-admin.header :title="$lead->name" :text="'Received '.$lead->created_at->forStaff()->format('M d, Y \a\t h:i A')" :back="route('admin.leads.index', $lead->spam_reason ? ['spam' => 1] : [])" :back-label="$lead->spam_reason ? 'Back to spam' : 'Back to leads'">
        <a href="mailto:{{ $lead->email }}" class="admin-button-light">Email</a>
        @if ($lead->phone)
            <a href="tel:{{ preg_replace('/[^\d+]/', '', $lead->phone) }}" class="admin-button-light">Call</a>
        @endif
    </x-admin.header>

    @if ($lead->spam_reason)
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <p><strong>In the spam list.</strong> {{ $lead->spam_reason }}. No emails were sent about it.</p>
            <form action="{{ route('admin.leads.spam', $lead) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="is_spam" value="0">
                <button type="submit" class="admin-button">This is a real customer</button>
            </form>
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Message">
                <p class="whitespace-pre-wrap break-words text-gray-700">{{ $lead->message }}</p>
            </x-admin.card>

            <x-admin.card title="Details">
                <dl class="grid gap-5 sm:grid-cols-2">
                    @foreach ($lead->summary() as $label => $value)
                        <div class="min-w-0">
                            <dt class="text-sm text-gray-500">{{ $label }}</dt>
                            <dd class="break-words font-medium text-gray-900">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </x-admin.card>

            <x-admin.card title="Files" text="Stored privately. Only admins can download them.">
                @forelse ($lead->files as $file)
                    <div class="flex items-center gap-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $file->original_name }}</p>
                            <p class="text-xs text-gray-500">{{ $file->category }}{{ $file->file_size ? ' · '.Number::fileSize($file->file_size) : '' }}</p>
                        </div>
                        <a href="{{ route('admin.files.download', $file) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800" aria-label="Download {{ $file->original_name }}">Download</a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No files were attached.</p>
                @endforelse
            </x-admin.card>

            <x-admin.card title="Notes" text="Only for the team. The customer never sees them.">
                <form action="{{ route('admin.leads.notes.store', $lead) }}" method="POST">
                    @csrf
                    <x-admin.textarea name="note" label="New note" rows="3" required maxlength="5000" />
                    <button type="submit" class="admin-button mt-3">Add note</button>
                </form>
                @foreach ($lead->notes as $note)
                    <div class="rounded-lg border border-amber-100 bg-amber-50 p-4">
                        <p class="whitespace-pre-wrap break-words text-sm text-gray-800">{{ $note->note }}</p>
                        <p class="mt-2 text-xs text-gray-600">{{ $note->user?->name ? $note->user->name.' · ' : '' }}{{ $note->created_at->forStaff()->format('d M Y, h:i A') }}</p>
                    </div>
                @endforeach
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Manage lead">
                <form action="{{ route('admin.leads.update', $lead) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-5">
                    <x-admin.select name="status" label="Status" :value="$lead->status" :options="array_combine(\App\Models\Lead::STATUSES, \App\Models\Lead::STATUSES)" required />
                    <x-admin.select name="priority" label="Priority" :value="$lead->priority" :options="array_combine(\App\Models\Lead::PRIORITIES, \App\Models\Lead::PRIORITIES)" required />
                    <x-admin.select name="assigned_to" label="Assigned to" :value="$lead->assigned_to" :options="$team" placeholder="Nobody yet" hint="Only admins can open leads. The person gets an email." />
                    <button type="submit" class="admin-button w-full">Save</button>
                    </div>
                </form>
            </x-admin.card>

            @unless ($lead->spam_reason)
                <x-admin.card title="Emails">
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-500">Alert to the team</dt>
                            <dd class="font-medium text-gray-900">{{ $lead->mailStatus('team_alerted_at') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Confirmation to the customer</dt>
                            <dd class="font-medium text-gray-900">{{ $lead->mailStatus('customer_replied_at') }}</dd>
                        </div>
                    </dl>
                </x-admin.card>
            @endunless

            <x-admin.card title="History">
                <ol class="space-y-4">
                    @forelse ($lead->timelines as $entry)
                        <li class="border-l-2 border-blue-200 pl-4 text-sm">
                            <p class="font-medium text-gray-900">{{ $entry->action }}</p>
                            @if ($entry->description)
                                <p class="break-words text-gray-600">{{ $entry->description }}</p>
                            @endif
                            <p class="mt-0.5 text-xs text-gray-500">{{ $entry->user?->name ? $entry->user->name.' · ' : '' }}{{ $entry->created_at->forStaff()->format('d M Y, h:i A') }}</p>
                        </li>
                    @empty
                        <li class="text-sm text-gray-500">Nothing recorded yet.</li>
                    @endforelse
                </ol>
            </x-admin.card>

            <div class="flex flex-wrap gap-3">
                @unless ($lead->spam_reason)
                    <form action="{{ route('admin.leads.spam', $lead) }}" method="POST" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="is_spam" value="1">
                        <button type="submit" class="admin-button-light w-full">Move to spam</button>
                    </form>
                @endunless
                <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="flex-1" data-confirm="Delete the lead from {{ $lead->name }}? The notes and files are deleted too. This cannot be undone.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="admin-button-light w-full text-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endsection
