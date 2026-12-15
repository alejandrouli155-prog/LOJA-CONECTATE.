@extends('layouts.app')

@section('titulo', 'Gestionar '.$reporte->codigo.' · Administración · Loja Conecta')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('admin.dashboard') }}">Administración</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('admin.reportes.index') }}">Reportes</a>
                <span aria-hidden="true">/</span>
                <span>{{ $reporte->codigo }}</span>
            </nav>

            <div class="fila mb-2" style="gap:.5rem">
                <span class="badge {{ $reporte->estado->badge() }}">{{ $reporte->estado->icono() }} {{ $reporte->estado->label() }}</span>
                <span class="chip">{{ $reporte->categoria->icono() }} {{ $reporte->categoria->label() }}</span>
                <span class="codigo">{{ $reporte->codigo }}</span>
            </div>

            <h1 style="font-size:clamp(1.5rem,2.6vw,2rem)">{{ $reporte->titulo }}</h1>
            <p class="subtitulo">
                Reportado por {{ $reporte->user->name }} · {{ $reporte->created_at->translatedFormat('d \d\e F \d\e Y · H:i') }}
            </p>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            @include('admin._nav')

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
                        <div class="panel__cabecera"><h2>Descripción</h2></div>
                        <div class="panel__cuerpo">
                            <p class="detalle__descripcion mb-0">{{ $reporte->descripcion }}</p>
                        </div>
                    </div>

                    @if ($reporte->tieneUbicacion())
                        <div class="tarjeta">
                            <div class="panel__cabecera">
                                <h2>Ubicación</h2>
                                <span class="pequeno suave">{{ number_format($reporte->latitud, 6) }}, {{ number_format($reporte->longitud, 6) }}</span>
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
                            <h2>Historial de seguimiento</h2>
                            <span class="badge badge--suave">{{ $reporte->historial->count() }} avances</span>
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
                                        <div class="timeline__autor">{{ $avance->user?->name ?? 'Sistema' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="detalle__lateral">
                    <div class="tarjeta" style="border-top:4px solid var(--verde-800)">
                        <div class="panel__cabecera"><h3>Actualizar estado</h3></div>
                        <div class="panel__cuerpo">
                            <form method="POST" action="{{ route('admin.reportes.estado', $reporte) }}">
                                @csrf
                                @method('PATCH')

                                <div class="campo">
                                    <label class="campo__label" for="estado">Nuevo estado</label>
                                    <select class="select" id="estado" name="estado" required>
                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado->value }}" @selected($reporte->estado === $estado)>
                                                {{ $estado->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="campo">
                                    <label class="campo__label" for="comentario">Observación</label>
                                    <textarea class="textarea" id="comentario" name="comentario" maxlength="1000" style="min-height:110px"
                                              placeholder="Detalla la acción realizada o el motivo del cambio…"></textarea>
                                    <span class="ayuda">Se mostrará públicamente en el seguimiento.</span>
                                </div>

                                <button type="submit" class="boton boton--primario boton--bloque">Guardar cambio</button>
                            </form>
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
                                    <div class="dato__label">Ciudadano</div>
                                    <div class="dato__valor">{{ $reporte->user->name }}</div>
                                    <div class="pequeno suave">{{ $reporte->user->email }}</div>
                                    @if ($reporte->user->telefono)
                                        <div class="pequeno suave">Tel: {{ $reporte->user->telefono }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="dato">
                                <span class="dato__icono" aria-hidden="true">🗓️</span>
                                <div>
                                    <div class="dato__label">Fecha del reporte</div>
                                    <div class="dato__valor">{{ $reporte->created_at->translatedFormat('d M Y · H:i') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="panel__cuerpo" style="border-top:1px solid var(--linea)">
                            <a href="{{ route('reportes.show', $reporte) }}" class="boton boton--contorno boton--bloque" target="_blank" rel="noopener">
                                Ver publicación pública ↗
                            </a>
                        </div>
                        <div class="panel__cuerpo" style="border-top:1px solid var(--linea)">
                            <form method="POST" action="{{ route('admin.reportes.destroy', $reporte) }}"
                                  data-confirmar="¿Eliminar definitivamente el reporte {{ $reporte->codigo }}? Esta acción no se puede deshacer.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="boton boton--peligro boton--bloque boton--sm">Eliminar reporte</button>
                            </form>
                            <p class="ayuda mb-0">Solo para reportes duplicados, spam o de prueba.</p>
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
