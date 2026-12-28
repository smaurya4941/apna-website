{{-- Label, control, help text and error of one form field. Used by the other x-form components.
     "bare" hides the label for the eye only: the control then shows the label as its placeholder. --}}
@props(['name', 'label', 'required' => false, 'help' => null, 'bare' => false])

<div>
    <label for="{{ $name }}" class="{{ $bare ? 'sr-only' : 'field-label' }}">{{ $label }}@unless ($required) <span class="font-normal text-slate-500">(optional)</span>@endunless</label>
    {{ $slot }}
    @if ($help)
        <p id="{{ $name }}-help" class="mt-1.5 text-sm text-ink">{{ $help }}</p>
    @endif
    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
