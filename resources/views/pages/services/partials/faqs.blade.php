@if (($faqs ?? collect())->isNotEmpty())
<section class="mt-20" id="faq">
    <h2 class="mb-6 text-2xl font-bold text-dark sm:text-3xl">Frequently Asked Questions</h2>
    <div class="space-y-3">
        @foreach ($faqs as $faq)
            <details class="group rounded-xl border border-slate-200 bg-white">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-semibold text-slate-800">
                    {{ $faq->question }}
                    <svg class="h-5 w-5 shrink-0 text-primary transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </summary>
                <p class="px-5 pb-5 leading-relaxed text-slate-600">{!! nl2br(e($faq->answer)) !!}</p>
            </details>
        @endforeach
    </div>
</section>
@endif
