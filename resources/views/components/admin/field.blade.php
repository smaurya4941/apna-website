{{-- Label, hint and error around any form control. The control uses the ids "{id}", "{id}-hint" and "{id}-error". --}}
@props(['id', 'label', 'error', 'hint' => null, 'required' => false, 'group' => false])

<div {{ $attributes }} @if ($group) role="group" aria-labelledby="{{ $id }}-label" @endif>
    <{{ $group ? 'p' : 'label' }} id="{{ $id }}-label" @unless ($group) for="{{ $id }}" @endunless class="mb-1.5 block text-sm font-medium text-gray-800">
        {{ $label }}
        @if ($required)<span class="text-red-600" aria-hidden="true">*</span>@endif
    </{{ $group ? 'p' : 'label' }}>
    {{ $slot }}
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-xs text-gray-500">{{ $hint }}</p>
    @endif
    @error($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
