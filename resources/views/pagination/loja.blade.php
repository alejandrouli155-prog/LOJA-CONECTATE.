@if ($paginator->hasPages())
    <nav class="paginacion" aria-label="Paginación de resultados">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true">←</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Página anterior">←</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="puntos">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="actual" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Página siguiente">→</a>
        @else
            <span aria-disabled="true">→</span>
        @endif
    </nav>

    <p class="paginacion__info">
        Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }} resultados
    </p>
@endif
