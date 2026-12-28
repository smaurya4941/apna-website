{{-- A row of <li> slides that moves by itself. Set the number of visible slides with the class [--per-view:3]. --}}
@props(['id', 'label'])

<ul id="{{ $id }}" data-slider aria-label="{{ $label }}" {{ $attributes->class('slider') }}>{{ $slot }}</ul>
<button type="button" hidden data-slider-pause="{{ $id }}" class="btn btn-primary btn-sm sr-only focus:not-sr-only focus:mx-auto focus:mt-4 focus:flex focus:w-fit">Pause slides</button>
