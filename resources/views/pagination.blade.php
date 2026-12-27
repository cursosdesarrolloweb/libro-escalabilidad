@if ($paginator->hasPages())
    <p class="pages">
        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}">Anterior</a>
        @endif
        @if ($paginator instanceof Illuminate\Contracts\Pagination\LengthAwarePaginator)
            Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}
            <a href="{{ $paginator->url($paginator->lastPage()) }}">Última</a>
        @endif
        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}">Siguiente</a>
        @endif
    </p>
@endif
