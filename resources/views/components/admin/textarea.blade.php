@props(['name', 'label', 'value' => null, 'hint' => null, 'required' => false, 'wrapper' => '', 'rows' => 4])

@php
    $key = str_replace(['[', ']'], ['.', ''], $name);
    $id = str_replace('.', '-', $key);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($errors->has($key) ? "{$id}-error" : ''));
    $control = $attributes->class('admin-input')->merge(array_filter([
        'id' => $id,
        'name' => $name,
        'required' => $required,
        'aria-describedby' => $describedBy,
        'aria-invalid' => $errors->has($key) ? 'true' : null,
    ]));
@endphp

<x-admin.field :$id :$label :$hint :$required :error="$key" :class="$wrapper">
    <textarea rows="{{ $rows }}" {{ $control }}>{{ old($key, $value) }}</textarea>
</x-admin.field>
