@props(['reporte'])

<article class="reporte-card">
    <a class="reporte-card__media" href="{{ route('reportes.show', $reporte) }}" aria-label="Ver detalle del reporte {{ $reporte->codigo }}">
        @if ($reporte->urlFoto())
            <img src="{{ $reporte->urlFoto() }}" alt="Fotografía del reporte: {{ $reporte->titulo }}" loading="lazy">
        @else
            <div class="reporte-card__sinfoto" aria-hidden="true">{{ $reporte->categoria->icono() }}</div>
        @endif
        <span class="reporte-card__badge badge {{ $reporte->estado->badge() }}">
            {{ $reporte->estado->icono() }} {{ $reporte->estado->label() }}
        </span>
        <span class="reporte-card__categoria">{{ $reporte->categoria->icono() }} {{ $reporte->categoria->label() }}</span>
    </a>

    <div class="reporte-card__cuerpo">
        <span class="reporte-card__codigo">{{ $reporte->codigo }}</span>
        <h3 class="reporte-card__titulo">
            <a href="{{ route('reportes.show', $reporte) }}">{{ $reporte->titulo }}</a>
        </h3>
        <div class="reporte-card__meta">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z"/>
                <circle cx="12" cy="10" r="2.5"/>
            </svg>
            <span>{{ $reporte->barrio }} · {{ \Illuminate\Support\Str::limit($reporte->direccion, 38) }}</span>
        </div>
    </div>

    <div class="reporte-card__pie">
        <span>{{ $reporte->created_at->diffForHumans() }}</span>
        <span>Por {{ \Illuminate\Support\Str::limit($reporte->user->name, 18) }}</span>
    </div>
</article>
