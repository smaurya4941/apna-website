@props(['id', 'title', 'published', 'edit', 'publish', 'destroy', 'view' => null, 'confirm' => 'Delete this for good?'])

<li data-id="{{ $id }}" class="flex flex-wrap items-center gap-x-3 gap-y-2 bg-white px-3 py-3 sm:flex-nowrap sm:px-4" x-bind:class="dragged === $el && 'opacity-50'">
    <span draggable="true" x-on:dragstart="startDrag($event)" x-on:dragend="endDrag()" class="hidden cursor-grab text-gray-400 hover:text-gray-600 active:cursor-grabbing sm:block" title="Drag to reorder" aria-hidden="true">
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 4a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm9-12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm0 6a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path></svg>
    </span>
    <span class="flex shrink-0 flex-col">
        @foreach ([[-1, 'up', 'M5 15l7-7 7 7'], [1, 'down', 'M19 9l-7 7-7-7']] as [$step, $direction, $path])
            <button type="button" x-on:click="move($event, {{ $step }})" class="rounded p-0.5 text-gray-400 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500" aria-label="Move {{ $title }} {{ $direction }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $path }}"></path></svg>
            </button>
        @endforeach
    </span>

    {{ $media ?? '' }}

    <div class="min-w-0 flex-1">
        <a href="{{ $edit }}" class="font-semibold text-gray-900 hover:text-blue-600">{{ $title }}</a>
        <div class="mt-0.5 flex flex-wrap items-center gap-2 text-sm text-gray-500">{{ $slot }}</div>
    </div>

    <div class="ml-auto flex w-full items-center justify-end gap-1 sm:w-auto">
        <form action="{{ $publish }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500" title="{{ $published ? 'Hide from the website' : 'Show on the website' }}">
                <x-admin.badge :color="$published ? 'green' : 'gray'">{{ $published ? 'Visible' : 'Hidden' }}</x-admin.badge>
                <span class="sr-only">{{ $published ? 'Hide' : 'Show' }} {{ $title }}</span>
            </button>
        </form>
        @if ($view)
            <a href="{{ $view }}" target="_blank" rel="noopener" class="admin-icon-button" aria-label="View {{ $title }} on the website" title="View on the website">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            </a>
        @endif
        <a href="{{ $edit }}" class="admin-icon-button" aria-label="Edit {{ $title }}" title="Edit">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 13l-2 5 5-2 9.036-9.036a2.5 2.5 0 00-3.536-3.536L9 13z"></path></svg>
        </a>
        <form action="{{ $destroy }}" method="POST" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{ $confirm }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-icon-button hover:!text-red-600" aria-label="Delete {{ $title }}" title="Delete">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-1 12a2 2 0 01-2 2H8a2 2 0 01-2-2L5 7m5 4v6m4-6v6M4 7h16M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"></path></svg>
            </button>
        </form>
    </div>
</li>
