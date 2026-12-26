@extends('layouts.admin')

@section('title', $user->exists ? 'Edit '.$user->name : 'Add user')

@section('content')
    <x-admin.header :title="$user->exists ? 'Edit '.$user->name : 'Add user'" :back="route('admin.users.index')" back-label="Back to users" />

    <x-admin.form :action="$user->exists ? route('admin.users.update', $user) : route('admin.users.store')" :method="$user->exists ? 'PUT' : 'POST'" :cancel="route('admin.users.index')">
        <x-admin.card title="Person">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input name="name" label="Name" :value="$user->name" required maxlength="100" autocomplete="off" />
                <x-admin.input type="email" name="email" label="Email (used to log in)" :value="$user->email" required maxlength="255" autocomplete="off" />
            </div>
        </x-admin.card>
        <x-admin.card title="Password" :text="$user->exists ? 'Leave empty to keep the current password. A new one logs this person out everywhere.' : 'Send it privately and ask them to change it under Profile.'">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.input type="password" name="password" label="Password" :required="! $user->exists" minlength="10" autocomplete="new-password" hint="At least 10 characters." />
                <x-admin.input type="password" name="password_confirmation" label="Repeat password" :required="! $user->exists" minlength="10" autocomplete="new-password" />
            </div>
        </x-admin.card>

        <x-slot:aside>
            <x-admin.card title="Access">
                <x-admin.select name="role" label="Role" :value="$user->role" :options="\App\Models\User::ROLES" required />
                <x-admin.toggle name="is_active" label="Can log in" :checked="$user->is_active" hint="Switching this off also ends open sessions." />
            </x-admin.card>
        </x-slot:aside>
    </x-admin.form>
@endsection
