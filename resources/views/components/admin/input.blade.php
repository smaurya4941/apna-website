@props(['name', 'label', 'value' => null, 'hint' => null, 'required' => false, 'wrapper' => '', 'type' => 'text'])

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
    <input type="{{ $type }}" @if ($type !== 'password') value="{{ old($key, $value) }}" @endif {{ $control }}>
</x-admin.field>
