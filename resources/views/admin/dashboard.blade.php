@extends('layouts.app')

@section('titulo', 'Panel administrativo · Loja Conecta')

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <span>Administración</span>
            </nav>
            <div class="cabecera-pagina__fila">
                <div>
                    <span class="eyebrow">Equipo administrador</span>
                    <h1>Panel de control</h1>
                    <p class="subtitulo">Resumen de la actividad ciudadana y estado de atención de los reportes.</p>
                </div>
                <a href="{{ route('admin.reportes.index') }}" class="boton boton--primario">Ir a la bandeja de reportes</a>
            </div>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            @include('admin._nav')

            <div class="stat-grid mb-4">
                <div class="stat stat--destacado">
                    <div class="stat__etiqueta">📋 Reportes totales</div>
                    <div class="stat__valor">{{ number_format($total) }}</div>
                    <div class="stat__nota">{{ $usuarios['total'] }} usuarios registrados</div>
                </div>
                @foreach ($porEstado as $fila)
                    <a href="{{ route('admin.reportes.index', ['estado' => $fila['estado']->value]) }}" class="stat">
                        <div class="stat__etiqueta">{{ $fila['estado']->icono() }} {{ $fila['estado']->label() }}</div>
                        <div class="stat__valor">{{ number_format($fila['total']) }}</div>
                        <div class="stat__nota">
                            {{ $total > 0 ? round($fila['total'] * 100 / $total) : 0 }}% del total
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="grid grid--2 mb-4">
                <div class="tarjeta">
                    <div class="panel__cabecera">
                        <h2>Reportes de los últimos 7 días</h2>
                        <span class="badge badge--suave">{{ $semana->sum('total') }} en total</span>
                    </div>
                    <div class="panel__cuerpo">
                        <div class="barras-semana">
                            @foreach ($semana as $dia)
                                <div class="barras-semana__item" title="{{ $dia['fecha'] }}: {{ $dia['total'] }} reportes">
                                    <span class="pequeno" style="font-weight:700">{{ $dia['total'] }}</span>
                                    <div class="barras-semana__barra" style="height: {{ max(4, round($dia['total'] * 100 / $maxSemana)) }}%"></div>
                                    <span class="barras-semana__etiqueta">{{ $dia['dia'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="tarjeta">
                    <div class="panel__cabecera">
                        <h2>Reportes por categoría</h2>
                        <span class="badge badge--suave">Histórico</span>
                    </div>
                    <div class="panel__cuerpo">
                        @php($maxCategoria = max(1, $porCategoria->max('total')))
                        <div class="barras">
                            @foreach ($porCategoria as $fila)
                                <div class="barra__fila">
                                    <span class="pequeno">{{ $fila['categoria']->icono() }} {{ $fila['categoria']->label() }}</span>
                                    <div class="barra__pista">
                                        <div class="barra__relleno" style="width: {{ round($fila['total'] * 100 / $maxCategoria) }}%"></div>
                                    </div>
                                    <span class="barra__valor">{{ $fila['total'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid--2 mb-4">
                <div class="tarjeta">
                    <div class="panel__cabecera">
                        <h2>Barrios con más reportes</h2>
                        <a href="{{ route('admin.reportes.index') }}" class="pequeno">Ver todos →</a>
                    </div>
                    <div class="panel__cuerpo">
                        @php($maxBarrio = max(1, (int) $porBarrio->max('total')))
                        <div class="barras">
                            @forelse ($porBarrio as $fila)
                                <div class="barra__fila">
                                    <span class="pequeno">{{ $fila->barrio }}</span>
                                    <div class="barra__pista">
                                        <div class="barra__relleno" style="width: {{ round($fila->total * 100 / $maxBarrio) }}%"></div>
                                    </div>
                                    <span class="barra__valor">{{ $fila->total }}</span>
                                </div>
                            @empty
                                <p class="suave pequeno mb-0">Todavía no hay reportes registrados.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="tarjeta">
                    <div class="panel__cabecera">
                        <h2>Comunidad</h2>
                        <span class="badge badge--resuelto">Usuarios</span>
                    </div>
                    <div class="panel__cuerpo">
                        <div class="dato">
                            <span class="dato__icono" aria-hidden="true">👥</span>
                            <div>
                                <div class="dato__label">Ciudadanos registrados</div>
                                <div class="dato__valor">{{ $usuarios['ciudadanos'] }}</div>
                            </div>
                        </div>
                        <div class="dato">
                            <span class="dato__icono" aria-hidden="true">🆕</span>
                            <div>
                                <div class="dato__label">Nuevos en los últimos 7 días</div>
                                <div class="dato__valor">{{ $usuarios['nuevos_semana'] }}</div>
                            </div>
                        </div>
                        <div class="dato">
                            <span class="dato__icono" aria-hidden="true">✅</span>
                            <div>
                                <div class="dato__label">Tasa de resolución</div>
                                <div class="dato__valor">{{ $total > 0 ? round($resueltos * 100 / $total) : 0 }}%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tarjeta">
                <div class="panel__cabecera">
                    <h2>Últimos reportes recibidos</h2>
                    <a href="{{ route('admin.reportes.index') }}" class="boton boton--contorno boton--sm">Bandeja completa</a>
                </div>
                <div class="tabla-envoltura" style="border:0;border-radius:0">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Reporte</th>
                                <th>Ciudadano</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ultimos as $reporte)
                                <tr>
                                    <td><span class="codigo">{{ $reporte->codigo }}</span></td>
                                    <td>
                                        <span class="tabla__titulo">{{ \Illuminate\Support\Str::limit($reporte->titulo, 52) }}</span>
                                        <span class="tabla__sub">{{ $reporte->categoria->label() }} · {{ $reporte->barrio }}</span>
                                    </td>
                                    <td class="pequeno">{{ $reporte->user->name }}</td>
                                    <td class="pequeno">{{ $reporte->created_at->format('d/m/Y') }}</td>
                                    <td><span class="badge {{ $reporte->estado->badge() }}">{{ $reporte->estado->label() }}</span></td>
                                    <td><a href="{{ route('admin.reportes.show', $reporte) }}" class="boton boton--contorno boton--sm">Ver</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="texto-centro suave">Todavía no hay reportes registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
