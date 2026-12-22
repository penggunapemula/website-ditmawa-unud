@props(['paginator'])
@if ($paginator->hasPages())
    <div class="pager">
        <span>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</span>
        <div class="pager-links">
            @if ($paginator->onFirstPage())<span class="is-disabled">‹</span>@else<a href="{{ $paginator->withQueryString()->previousPageUrl() }}" rel="prev">‹</a>@endif
            @foreach ($paginator->withQueryString()->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page == $paginator->currentPage())<span class="is-current">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
            @endforeach
            @if ($paginator->hasMorePages())<a href="{{ $paginator->withQueryString()->nextPageUrl() }}" rel="next">›</a>@else<span class="is-disabled">›</span>@endif
        </div>
    </div>
@endif
