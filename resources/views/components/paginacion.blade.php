@if ($paginador->hasPages())
    <nav class="cm-pagination" aria-label="Paginación">
        @if ($paginador->previousPageUrl())
            <a href="{{ $paginador->previousPageUrl() }}" rel="prev">← Anterior</a>
        @endif
        <span>Página {{ $paginador->currentPage() }} de {{ $paginador->lastPage() }}</span>
        @if ($paginador->nextPageUrl())
            <a href="{{ $paginador->nextPageUrl() }}" rel="next">Siguiente →</a>
        @endif
    </nav>
    @once
        @push('styles')
            <style>
                .cm-pagination { display: flex; gap: 1rem; align-items: center; justify-content: center; flex-wrap: wrap; padding: 1rem; }
                .cm-pagination a { color: inherit; text-decoration: underline; text-underline-offset: .2em; }
            </style>
        @endpush
    @endonce
@endif
