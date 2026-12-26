@props(['name', 'label', 'required' => false])

<x-form.field :$name :$label :$required>
    <select id="{{ $name }}" name="{{ $name }}" @required($required)
            @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
            {{ $attributes->class('field-input') }}>
        {{ $slot }}
    </select>
</x-form.field>
