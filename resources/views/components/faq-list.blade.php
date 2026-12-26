@props(['faqs'])

<div class="divide-y divide-slate-200 border-y border-slate-200">
    @foreach ($faqs as $faq)
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-semibold text-dark hover:text-primary [&::-webkit-details-marker]:hidden">
                {{ $faq->question }}
                <x-icon name="chevron-down" class="h-5 w-5 text-slate-500 transition-transform group-open:rotate-180" />
            </summary>
            <p class="pb-6 pr-10 leading-relaxed text-slate-600">{!! nl2br(e($faq->answer)) !!}</p>
        </details>
    @endforeach
</div>
