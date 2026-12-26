@if($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
    @if($paginator->onFirstPage())<span class="btn btn-ghost" aria-disabled="true">Sebelumnya</span>@else<a class="btn btn-ghost" rel="prev" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endif
    <span>Halaman {{ $paginator->currentPage() }}@if(method_exists($paginator, 'lastPage')) dari {{ $paginator->lastPage() }}@endif</span>
    @if($paginator->hasMorePages())<a class="btn btn-ghost" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@else<span class="btn btn-ghost" aria-disabled="true">Berikutnya</span>@endif
</nav>
@endif
