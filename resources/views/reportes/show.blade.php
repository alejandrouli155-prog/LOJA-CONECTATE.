@extends('layouts.app')

@section('titulo', $reporte->codigo.' · '.$reporte->titulo.' · Loja Conecta')
@section('descripcion', \Illuminate\Support\Str::limit($reporte->descripcion, 150))

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('reportes.index') }}">Reportes</a>
                <span aria-hidden="true">/</span>
                <span>{{ $reporte->codigo }}</span>
            </nav>

            <div class="fila mb-2" style="gap:.5rem">
                <span class="badge {{ $reporte->estado->badge() }}">{{ $reporte->estado->icono() }} {{ $reporte->estado->label() }}</span>
                <span class="chip">{{ $reporte->categoria->icono() }} {{ $reporte->categoria->label() }}</span>
                @if (auth()->id() === $reporte->user_id)
                    <span class="badge badge--admin">Tu reporte</span>
                @endif
            </div>

            <h1 class="detalle__titulo">{{ $reporte->titulo }}</h1>

            <div class="detalle__meta">
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    {{ $reporte->barrio }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    {{ $reporte->created_at->translatedFormat('d \d\e F \d\e Y') }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                    {{ $reporte->user->name }}
                </span>
                <span class="codigo">{{ $reporte->codigo }}</span>
            </div>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            <div class="detalle">
                <div class="detalle__principal">
                    <div class="detalle__foto">
                        @if ($reporte->urlFoto())
                            <img src="{{ $reporte->urlFoto() }}" alt="Fotografía del reporte {{ $reporte->codigo }}">
                        @else
                            <div class="detalle__sinfoto" aria-hidden="true">{{ $reporte->categoria->icono() }}</div>
                        @endif
                    </div>

                    <div class="tarjeta">
                        <div class="panel__cabecera">
                            <h2>Descripción del problema</h2>
                            <span class="pequeno suave">Reportado {{ $reporte->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="panel__cuerpo">
                            <p class="detalle__descripcion mb-0">{{ $reporte->descripcion }}</p>
                        </div>
                    </div>

                    @if ($reporte->tieneUbicacion())
                        <div class="tarjeta">
                            <div class="panel__cabecera">
                                <h2>Ubicación</h2>
                                <span class="pequeno suave">
                                    {{ number_format($reporte->latitud, 6) }}, {{ number_format($reporte->longitud, 6) }}
                                </span>
                            </div>
                            <div class="panel__cuerpo" style="padding:.75rem">
                                <div class="mapa mapa--compacto" id="mapaDetalle"
                                     data-lat="{{ $reporte->latitud }}"
                                     data-lng="{{ $reporte->longitud }}"
                                     data-titulo="{{ $reporte->titulo }}"
                                     data-barrio="{{ $reporte->barrio }}"
                                     role="application"
                                     aria-label="Mapa con la ubicación del reporte"></div>
                            </div>
                        </div>
                    @endif

                    <div class="tarjeta">
                        <div class="panel__cabecera">
                            <h2>Seguimiento del caso</h2>
                            <span class="badge {{ $reporte->estado->badge() }}">{{ $reporte->estado->label() }}</span>
                        </div>
                        <div class="panel__cuerpo">
                            <div class="timeline">
                                @foreach ($reporte->historial as $avance)
                                    <div class="timeline__item timeline__item--{{ $avance->estado->value }}">
                                        <span class="timeline__punto" aria-hidden="true"></span>
                                        <div class="timeline__cabecera">
                                            <span class="timeline__titulo">{{ $avance->estado->icono() }} {{ $avance->estado->label() }}</span>
                                            <span class="timeline__fecha">{{ $avance->created_at->translatedFormat('d M Y · H:i') }}</span>
                                        </div>
                                        @if ($avance->comentario)
                                            <p class="timeline__texto">{{ $avance->comentario }}</p>
                                        @endif
                                        <div class="timeline__autor">
                                            Registrado por {{ $avance->user?->name ?? 'Loja Conecta' }}
                                            @if ($avance->user?->esAdmin())
                                                · Equipo administrador
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="detalle__lateral">
                    <div class="tarjeta" style="border-top:4px solid var(--verde-600)">
                        <div class="panel__cuerpo">
                            <span class="dato__label">Estado actual</span>
                            <div class="fila mb-2" style="gap:.5rem">
                                <span class="badge {{ $reporte->estado->badge() }}" style="font-size:.82rem;padding:.4rem .8rem">
                                    {{ $reporte->estado->icono() }} {{ $reporte->estado->label() }}
                                </span>
                            </div>
                            <p class="pequeno suave mb-0">{{ $reporte->estado->descripcion() }}</p>

                            @if ($reporte->estado === \App\Enums\EstadoReporte::Resuelto && $reporte->resuelto_at)
                                <div class="alerta alerta--exito mt-2" style="font-size:.82rem">
                                    <span aria-hidden="true">🎉</span>
                                    <span>Resuelto el {{ $reporte->resuelto_at->translatedFormat('d M Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="tarjeta mt-3">
                        <div class="panel__cabecera"><h3>Datos del reporte</h3></div>
                        <div class="panel__cuerpo">
                            <div class="dato">
                                <span class="dato__icono" aria-hidden="true">🏷️</span>
                                <div>
                                    <div class="dato__label">Código</div>
                                    <div class="dato__valor">{{ $reporte->codigo }}</div>
                                </div>
                            </div>
                            <div class="dato">
                                <span class="dato__icono" aria-hidden="true">{{ $reporte->categoria->icono() }}</span>
                                <div>
                                    <div class="dato__label">Categoría</div>
                                    <div class="dato__valor">{{ $reporte->categoria->label() }}</div>
                                </div>
                            </div>
                            <div class="dato">
                                <span class="dato__icono" aria-hidden="true">📍</span>
                                <div>
                                    <div class="dato__label">Ubicación</div>
                                    <div class="dato__valor">{{ $reporte->barrio }}</div>
                                    <div class="pequeno suave">{{ $reporte->direccion }}</div>
                                    @if ($reporte->referencia)
                                        <div class="pequeno suave">Ref: {{ $reporte->referencia }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="dato">
                                <span class="dato__icono" aria-hidden="true">👤</span>
                                <div>
                                    <div class="dato__label">Reportado por</div>
                                    <div class="dato__valor">{{ $reporte->user->name }}</div>
                                    <div class="pequeno suave">{{ $reporte->created_at->translatedFormat('d M Y · H:i') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (auth()->check() && auth()->user()->esAdmin())
                        <div class="tarjeta mt-3" style="border-top:4px solid var(--verde-800)">
                            <div class="panel__cabecera">
                                <h3>🛠️ Gestión administrativa</h3>
                            </div>
                            <div class="panel__cuerpo">
                                <form method="POST" action="{{ route('admin.reportes.estado', $reporte) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div class="campo">
                                        <label class="campo__label" for="estado">Nuevo estado</label>
                                        <select class="select" id="estado" name="estado" required>
                                            @foreach (\App\Enums\EstadoReporte::cases() as $estado)
                                                <option value="{{ $estado->value }}" @selected($reporte->estado === $estado)>
                                                    {{ $estado->label() }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="campo">
                                        <label class="campo__label" for="comentario">Observación de seguimiento</label>
                                        <textarea class="textarea" id="comentario" name="comentario" style="min-height:90px"
                                                  maxlength="1000" placeholder="Ej: Cuadrilla asignada, visita programada para el jueves…"></textarea>
                                    </div>

                                    <button type="submit" class="boton boton--primario boton--bloque">Actualizar estado</button>
                                </form>
                                <a href="{{ route('admin.reportes.index') }}" class="boton boton--fantasma boton--bloque mt-1">
                                    Volver a la bandeja
                                </a>
                            </div>
                        </div>
                    @endif

                    <div class="tarjeta mt-3">
                        <div class="panel__cuerpo">
                            <span class="dato__label">Comparte este reporte</span>
                            <p class="pequeno suave">Ayuda a que más vecinos conozcan el caso.</p>
                            <button type="button" class="boton boton--contorno boton--bloque" data-copiar="{{ url()->current() }}">
                                🔗 Copiar enlace
                            </button>
                            <a href="{{ route('reportes.create') }}" class="boton boton--fantasma boton--bloque mt-1">
                                ➕ Reportar otro problema
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/mapa.js') }}?v=1.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            LojaConectaMapas.iniciarDetalle(document.getElementById('mapaDetalle'));
        });
    </script>
@endpush
