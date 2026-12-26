{{--
    Search title and description with a live Google preview, and the link preview picture.
    "title" and "text" name the form fields that are used while the search fields are empty.
    "path" is the address in front of the slug. The script is searchPreview in resources/js/admin.js.
--}}
@props(['record', 'path', 'title' => 'title', 'text' => 'summary', 'textLabel' => 'summary', 'fallbackImage' => null])

@php
    $ownImage = \App\Support\Media::url($record->og_image);
    $currentImage = $ownImage ?? \App\Support\Seo::image($fallbackImage)['url'];
@endphp

<x-admin.card title="Google and link previews" :text="'Optional. The title and '.$textLabel.' are used when these are empty.'">
    <div class="space-y-5" x-data="searchPreview({ title: @js($title), text: @js($text), company: @js(config('company.name')) })">
        <div class="rounded-lg border border-gray-200 bg-white p-4" aria-hidden="true">
            <p class="mb-3 text-xs font-medium text-gray-500">Preview in Google</p>
            <p class="text-sm leading-tight text-gray-900">{{ config('company.name') }}</p>
            <p class="truncate text-xs text-gray-600">{{ preg_replace('#^https?://#', '', $path) }}/<span x-text="slug"></span></p>
            <p class="mt-1.5 line-clamp-1 text-lg leading-snug text-[#1a0dab]" x-text="fullTitle"></p>
            <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-gray-600" x-text="description || 'Google picks a text from the page.'"></p>
        </div>

        <div>
            <x-admin.input name="meta_title" label="Search title" :value="$record->meta_title" maxlength="70" hint="Start with the words customers search for. The company name is added at the end." />
            <p class="mt-1 text-xs" x-bind:class="titleState.good ? 'text-green-700' : 'text-amber-700'" x-text="titleState.text"></p>
        </div>
        <div>
            <x-admin.textarea name="meta_description" label="Search description" :value="$record->meta_description" rows="3" maxlength="170" hint="Say what the page offers and why to open it." />
            <p class="mt-1 text-xs" x-bind:class="descriptionState.good ? 'text-green-700' : 'text-amber-700'" x-text="descriptionState.text"></p>
        </div>

        <x-admin.image name="share_image" label="Link preview picture" :url="$currentImage"
            :hint="($ownImage ? '' : 'Now showing the standard picture. ').'Used when the page is shared on WhatsApp, LinkedIn or Facebook. Cut to 1200 × 630. JPG, PNG or WebP, up to 5 MB.'" />
        @if ($ownImage)
            <x-admin.toggle name="remove_share_image" label="Remove this picture" hint="The standard picture is used instead." />
        @endif
    </div>
</x-admin.card>
