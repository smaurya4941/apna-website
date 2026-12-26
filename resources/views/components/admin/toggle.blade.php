@props(['name', 'label', 'checked' => false, 'hint' => null])

{{-- The hidden field is sent when the switch is off. --}}
<label class="flex cursor-pointer items-start justify-between gap-4">
    <span>
        <span class="block text-sm font-medium text-gray-800">{{ $label }}</span>
        @if ($hint)
            <span class="mt-0.5 block text-xs text-gray-500">{{ $hint }}</span>
        @endif
    </span>
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" role="switch" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="peer sr-only">
        <span class="h-6 w-11 rounded-full bg-gray-300 transition-colors peer-checked:bg-blue-600 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500 peer-focus-visible:ring-offset-2"></span>
        <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></span>
    </span>
</label>
