@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="dash-pagination" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="dash-pagination__nav is-disabled"><i class="bi bi-chevron-left"></i></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="dash-pagination__nav" rel="prev"><i class="bi bi-chevron-left"></i></a>
        @endif

        @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if ($page == $paginator->currentPage())
                <span class="dash-pagination__page is-current">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="dash-pagination__page">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="dash-pagination__nav" rel="next"><i class="bi bi-chevron-right"></i></a>
        @else
            <span class="dash-pagination__nav is-disabled"><i class="bi bi-chevron-right"></i></span>
        @endif

        <span class="dash-pagination__info">{{ $paginator->total() }} registos</span>
    </nav>
@endif
