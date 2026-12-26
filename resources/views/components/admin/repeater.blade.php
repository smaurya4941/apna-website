{{-- Rows of text. With "fields" every row has several named fields. --}}
@props(['name', 'label', 'rows', 'hint' => null, 'fields' => null, 'max' => 12, 'add' => 'Add', 'placeholder' => ''])

@php
    $blank = $fields ? array_fill_keys(array_keys($fields), '') : '';
    // Empty form fields come back as null after a failed save.
    $current = array_map(
        fn ($row) => $fields ? array_map(fn ($value) => $value ?? '', array_intersect_key((array) $row, $blank)) : (string) $row,
        array_values((array) old($name, $rows ?? [])),
    );
@endphp

<x-admin.field :id="$name" :$label :$hint :error="$name" group>
    <div x-data="repeater(@js($current), @js($blank), {{ $max }})">
        <div x-ref="rows" class="space-y-3">
            <template x-for="(row, index) in rows" x-bind:key="row.key">
                <div class="flex items-start gap-2">
                    @if ($fields)
                        <div class="grid flex-1 gap-2 sm:grid-cols-3">
                            @foreach ($fields as $field => $text)
                                <input type="text" class="admin-input {{ $loop->first ? '' : 'sm:col-span-2' }}" placeholder="{{ $text }}"
                                    x-model="row.value.{{ $field }}"
                                    x-bind:name="`{{ $name }}[${index}][{{ $field }}]`"
                                    x-bind:aria-label="`{{ $text }} ${index + 1}`">
                            @endforeach
                        </div>
                    @else
                        <input type="text" class="admin-input flex-1" placeholder="{{ $placeholder }}" name="{{ $name }}[]" x-model="row.value" x-bind:aria-label="`{{ $label }} ${index + 1}`">
                    @endif
                    <button type="button" class="admin-icon-button hover:!text-red-600" x-on:click="remove(index)" x-bind:aria-label="`Remove row ${index + 1}`">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </template>
        </div>
        <button type="button" class="mt-3 text-sm font-semibold text-blue-600 hover:text-blue-800" x-on:click="add()" x-show="rows.length < {{ $max }}">+ {{ $add }}</button>
    </div>
    @foreach ($errors->get("{$name}.*") as $messages)
        <p class="mt-1.5 text-sm text-red-600">{{ $messages[0] }}</p>
    @endforeach
</x-admin.field>
