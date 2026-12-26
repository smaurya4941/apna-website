@props(['action', 'method' => 'POST', 'cancel', 'submit' => 'Save'])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" x-data="adminForm" x-on:submit="busy = true" x-on:pageshow.window="busy = false">
    @csrf
    @method($method)

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <p class="font-semibold">Nothing was saved yet. Please check:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach (array_unique($errors->all()) as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">{{ $slot }}</div>
        <div class="space-y-6">
            {{ $aside ?? '' }}
            <div class="flex gap-3">
                <button type="submit" class="admin-button flex-1" x-bind:disabled="busy">
                    <span x-text="busy ? 'Saving…' : @js($submit)">{{ $submit }}</span>
                </button>
                <a href="{{ $cancel }}" class="admin-button-light">Cancel</a>
            </div>
        </div>
    </div>
</form>
