@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Phân trang">
        @if ($paginator->onFirstPage())
            <span class="is-disabled" aria-disabled="true">Trước</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Trước</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="is-disabled">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Trang {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Sau</a>
        @else
            <span class="is-disabled" aria-disabled="true">Sau</span>
        @endif
    </nav>
    <p class="pagination-info">Đang xem {{ $paginator->firstItem() }} đến {{ $paginator->lastItem() }} trong tổng số {{ $paginator->total() }} mục</p>
@endif
