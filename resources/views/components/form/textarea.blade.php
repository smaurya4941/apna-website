@props(['name', 'label', 'required' => false])

<x-form.field :$name :$label :$required>
    <textarea id="{{ $name }}" name="{{ $name }}" @required($required)
              @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
              {{ $attributes->merge(['rows' => 5])->class('field-input') }}>{{ old($name) }}</textarea>
</x-form.field>
