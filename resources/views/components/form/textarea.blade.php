@props(['name', 'label', 'required' => false, 'bare' => false])

<x-form.field :$name :$label :$required :$bare>
    <textarea id="{{ $name }}" name="{{ $name }}" @required($required)
              @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
              @if ($bare) placeholder="{{ $label }}{{ $required ? '*' : '' }}" @endif
              {{ $attributes->merge(['rows' => 5])->class('field-input') }}>{{ old($name) }}</textarea>
</x-form.field>
