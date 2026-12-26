@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <x-admin.header title="Users" text="One login per person. Admins manage everything; editors manage website content and do not see leads.">
        <a href="{{ route('admin.users.create') }}" class="admin-button">Add user</a>
    </x-admin.header>

    <ul class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @foreach ($users as $user)
            <li class="flex flex-wrap items-center gap-3 px-4 py-3">
                <x-avatar :initials="$user->initials()" class="h-10 w-10 text-sm" />
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-gray-900">{{ $user->name }} @if ($user->is(auth()->user()))<span class="font-normal text-gray-500">(you)</span>@endif</p>
                    <p class="truncate text-sm text-gray-500">{{ $user->email }}</p>
                </div>
                <x-admin.badge :color="$user->isAdmin() ? 'blue' : 'gray'">{{ ucfirst($user->role) }}</x-admin.badge>
                <x-admin.badge :color="$user->is_active ? 'green' : 'amber'">{{ $user->is_active ? 'Active' : 'Switched off' }}</x-admin.badge>
                <a href="{{ route('admin.users.edit', $user) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800" aria-label="Edit {{ $user->name }}">Edit</a>
                @unless ($user->is(auth()->user()))
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm(this.dataset.confirm)" data-confirm="Delete the login of {{ $user->name }}? Their blog posts and lead notes are kept.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-800" aria-label="Delete {{ $user->name }}">Delete</button>
                    </form>
                @endunless
            </li>
        @endforeach
    </ul>
@endsection
