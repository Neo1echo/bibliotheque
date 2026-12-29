@if($paginator->hasPages())
    <nav class="pagination" aria-label="Pages">
        @if(! $paginator->onFirstPage())
            <a class="bouton bouton-secondaire" href="{{ $paginator->previousPageUrl() }}">Page précédente</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())
            <a class="bouton bouton-secondaire" href="{{ $paginator->nextPageUrl() }}">Page suivante</a>
        @endif
    </nav>
@endif
