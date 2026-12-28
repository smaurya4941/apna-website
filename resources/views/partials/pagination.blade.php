{{-- Round page numbers with arrows. Laravel shortens long lists: $elements holds the pages to show, and "..." for a gap. --}}
@if ($paginator->hasPages())
    @php $circle = 'flex h-11 w-11 items-center justify-center rounded-full border font-heading font-bold transition-colors sm:h-[50px] sm:w-[50px]'; @endphp
    <nav aria-label="Pages" class="mt-14">
        <p class="sr-only">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</p>
        <ul class="flex flex-wrap items-center justify-center gap-2.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-hidden="true" class="{{ $circle }} border-slate-200 text-slate-400"><x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem] rotate-180" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page" class="{{ $circle }} border-slate-300 text-dark hover:border-accent hover:bg-accent"><x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem] rotate-180" /></a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li aria-hidden="true" class="px-1 text-ink">…</li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" aria-label="Page {{ $page }}" class="{{ $circle }} border-accent bg-accent text-dark">{{ sprintf('%02d', $page) }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Page {{ $page }}" class="{{ $circle }} border-slate-300 text-dark hover:border-accent hover:bg-accent">{{ sprintf('%02d', $page) }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page" class="{{ $circle }} border-slate-300 text-dark hover:border-accent hover:bg-accent"><x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem]" /></a>
                @else
                    <span aria-hidden="true" class="{{ $circle }} border-slate-200 text-slate-400"><x-icon name="arrow-right" class="h-[1.125rem] w-[1.125rem]" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
