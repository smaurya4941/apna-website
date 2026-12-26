{{-- Numbered steps: a list of ['title' => ..., 'text' => ...]. --}}
@props(['steps'])

<ol class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($steps as $step)
        <li class="border-t-2 border-primary pt-5">
            <span class="text-sm font-semibold text-primary" aria-hidden="true">{{ $loop->iteration }}</span>
            <h3 class="heading-3 mt-1">{{ $step['title'] }}</h3>
            @if ($step['text'] ?? null)
                <p class="mt-2 leading-relaxed text-slate-600">{{ $step['text'] }}</p>
            @endif
        </li>
    @endforeach
</ol>
