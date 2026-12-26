{{-- Label, control, help text and error of one form field. Used by the other x-form components. --}}
@props(['name', 'label', 'required' => false, 'help' => null])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}@unless ($required) <span class="font-normal text-slate-500">(optional)</span>@endunless</label>
    {{ $slot }}
    @if ($help)
        <p id="{{ $name }}-help" class="mt-1.5 text-sm text-slate-600">{{ $help }}</p>
    @endif
    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
