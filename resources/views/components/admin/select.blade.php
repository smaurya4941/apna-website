@props(['name', 'label', 'value' => null, 'hint' => null, 'required' => false, 'wrapper' => '', 'options', 'placeholder' => null])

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
    <select {{ $control }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $option => $text)
            <option value="{{ $option }}" @selected((string) old($key, $value) === (string) $option)>{{ $text }}</option>
        @endforeach
    </select>
</x-admin.field>
