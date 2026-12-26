@props(['name', 'label', 'type' => 'text', 'required' => false, 'help' => null])

<x-form.field :$name :$label :$required :$help>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @required($required)
           @if ($type !== 'file') value="{{ old($name) }}" @endif
           @error($name) aria-invalid="true" @enderror
           @if ($help || $errors->has($name)) aria-describedby="{{ trim(($help ? "{$name}-help " : '').($errors->has($name) ? "{$name}-error" : '')) }}" @endif
           {{ $attributes->class([
               'field-input' => $type !== 'file',
               'block w-full rounded-lg border border-slate-400 bg-white text-sm text-slate-600 file:mr-4 file:min-h-[3rem] file:cursor-pointer file:border-0 file:bg-slate-100 file:px-4 file:font-semibold file:text-dark hover:file:bg-slate-200' => $type === 'file',
           ]) }}>
</x-form.field>
