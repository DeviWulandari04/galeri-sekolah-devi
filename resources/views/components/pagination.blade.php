@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="page-link" style="opacity:.45">&larr;</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}">&larr;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-link">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    <a href="{{ $url }}" class="page-link {{ $page === $paginator->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}">&rarr;</a>
        @else
            <span class="page-link" style="opacity:.45">&rarr;</span>
        @endif
    </nav>
@endif
