{{-- Result of a submitted form. It takes focus, so it scrolls into view and is read aloud. --}}
@if (session('success'))
    <div role="status" tabindex="-1" x-data x-init="$nextTick(() => { $el.focus({ preventScroll: true }); $el.scrollIntoView({ block: 'center', behavior: 'instant' }) })" class="mb-6 flex gap-3 rounded-lg border border-emerald-300 bg-emerald-50 p-4 text-emerald-900">
        <x-icon name="check" class="mt-0.5 h-5 w-5" />
        <p class="font-medium">{{ session('success') }}</p>
    </div>
@elseif ($errors->any())
    <div role="alert" tabindex="-1" x-data x-init="$nextTick(() => { $el.focus({ preventScroll: true }); $el.scrollIntoView({ block: 'center', behavior: 'instant' }) })" class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-900">
        <p class="font-semibold">Your message was not sent. Please check the following:</p>
        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
