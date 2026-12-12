@if($paginator->hasPages())
<nav class="pagination" aria-label="Pagination">
@if($paginator->previousPageUrl())<a class="button outline small" href="{{ $paginator->previousPageUrl() }}">← Précédent</a>@endif
<span>Page {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
@if($paginator->nextPageUrl())<a class="button outline small" href="{{ $paginator->nextPageUrl() }}">Suivant →</a>@endif
</nav>
@endif
