@props(['name', 'label', 'url' => null, 'hint' => 'JPG, PNG or WebP, up to 5 MB.', 'required' => false, 'round' => false])

@php $shape = $round ? 'h-28 w-28 rounded-full' : 'aspect-video w-full rounded-lg'; @endphp

<x-admin.field :id="$name" :$label :$hint :$required :error="$name" x-data="imagePreview">
    <div class="{{ $shape }} mb-3 flex items-center justify-center overflow-hidden border border-gray-200 bg-gray-50 text-sm text-gray-400">
        <template x-if="previews.length"><img x-bind:src="previews[0]" alt="New image" class="h-full w-full object-cover"></template>
        <template x-if="!previews.length">
            @if ($url)
                <img src="{{ $url }}" alt="Current image" class="h-full w-full object-cover">
            @else
                <span>No image</span>
            @endif
        </template>
    </div>
    <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" @required($required) x-on:change="show($event)" aria-describedby="{{ $name }}-hint"
        class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
</x-admin.field>
