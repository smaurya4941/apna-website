@props(['url'])

<div x-data="sortableList(@js($url))">
    <ul x-ref="rows" x-on:dragover.prevent="dragOver($event)" x-on:drop.prevent class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        {{ $slot }}
    </ul>
    <p class="mt-2 min-h-5 text-sm text-gray-500" role="status" x-text="status"></p>
</div>
