@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Paginação">
        <p class="pagination-info">
            Mostrando
            @if ($paginator->firstItem())
                <strong>{{ $paginator->firstItem() }}</strong>
                a
                <strong>{{ $paginator->lastItem() }}</strong>
            @else
                {{ $paginator->count() }}
            @endif
            de
            <strong>{{ $paginator->total() }}</strong>
            resultados
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="disabled" aria-disabled="true">Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="disabled" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima</a>
            @else
                <span class="disabled" aria-disabled="true">Próxima</span>
            @endif
        </div>
    </nav>
@endif
