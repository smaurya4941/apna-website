@if ($paginator->hasPages())
    <nav aria-label="Pages" class="mt-12 flex items-center justify-between gap-4">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <x-button :href="$paginator->previousPageUrl()" variant="secondary" small rel="prev">Previous</x-button>
        @endif
        <span class="text-ink">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <x-button :href="$paginator->nextPageUrl()" variant="secondary" small rel="next">Next</x-button>
        @else
            <span></span>
        @endif
    </nav>
@endif
