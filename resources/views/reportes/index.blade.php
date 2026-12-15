@extends('layouts.app')

@section('titulo', 'Reportes ciudadanos · Loja Conecta')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <span>Reportes</span>
            </nav>
            <div class="cabecera-pagina__fila">
                <div>
                    <span class="eyebrow">Explorador público</span>
                    <h1>Reportes de la ciudad</h1>
                    <p class="subtitulo">Consulta los casos registrados por la ciudadanía y el estado de su atención.</p>
                </div>
                <a href="{{ route('reportes.create') }}" class="boton boton--primario">➕ Crear un reporte</a>
            </div>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            <div class="panel-filtros">
                <form method="GET" action="{{ route('reportes.index') }}" role="search">
                    <div class="campo">
                        <label class="campo__label" for="buscar">Buscar</label>
                        <input class="input" type="search" id="buscar" name="buscar" value="{{ $filtros['buscar'] }}"
                               placeholder="Título, código o dirección…">
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="categoria">Categoría</label>
                        <select class="select" id="categoria" name="categoria">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->value }}" @selected($filtros['categoria'] === $categoria->value)>
                                    {{ $categoria->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="estado">Estado</label>
                        <select class="select" id="estado" name="estado">
                            <option value="">Todos</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->value }}" @selected($filtros['estado'] === $estado->value)>
                                    {{ $estado->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="campo">
                        <label class="campo__label" for="barrio">Barrio</label>
                        <select class="select" id="barrio" name="barrio">
                            <option value="">Todos</option>
                            @foreach ($barrios as $barrio)
                                <option value="{{ $barrio }}" @selected($filtros['barrio'] === $barrio)>{{ $barrio }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="panel-filtros__acciones">
                        <button type="submit" class="boton boton--primario">Filtrar</button>
                        @if (array_filter($filtros))
                            <a href="{{ route('reportes.index') }}" class="boton boton--fantasma">Limpiar</a>
                        @endif
                    </div>
                </form>
            </div>

            @if (array_filter($filtros))
                <div class="filtros-activos">
                    <span class="pequeno suave">Filtros activos:</span>
                    @if ($filtros['buscar'])
                        <a class="chip" href="{{ route('reportes.index', array_filter(array_merge($filtros, ['buscar' => null]))) }}">
                            “{{ $filtros['buscar'] }}” ✕
                        </a>
                    @endif
                    @if ($filtros['categoria'])
                        <a class="chip" href="{{ route('reportes.index', array_filter(array_merge($filtros, ['categoria' => null]))) }}">
                            {{ \App\Enums\CategoriaReporte::tryFrom($filtros['categoria'])?->label() ?? $filtros['categoria'] }} ✕
                        </a>
                    @endif
                    @if ($filtros['estado'])
                        <a class="chip" href="{{ route('reportes.index', array_filter(array_merge($filtros, ['estado' => null]))) }}">
                            {{ \App\Enums\EstadoReporte::tryFrom($filtros['estado'])?->label() ?? $filtros['estado'] }} ✕
                        </a>
                    @endif
                    @if ($filtros['barrio'])
                        <a class="chip" href="{{ route('reportes.index', array_filter(array_merge($filtros, ['barrio' => null]))) }}">
                            {{ $filtros['barrio'] }} ✕
                        </a>
                    @endif
                </div>
            @endif

            <div class="tarjeta mb-4">
                <div class="panel__cabecera">
                    <h2>🗺️ Mapa de incidencias</h2>
                    <div class="fila pequeno suave" style="gap:.8rem">
                        <span><span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#d99a00"></span> Pendiente</span>
                        <span><span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#2b7fc4"></span> En proceso</span>
                        <span><span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:#0d7f5c"></span> Resuelto</span>
                    </div>
                </div>
                <div class="panel__cuerpo" style="padding:.75rem">
                    <div class="mapa mapa--grande" id="mapaReportes"
                         data-marcadores="{{ json_encode($marcadores) }}"
                         data-altura="1"
                         role="application"
                         aria-label="Mapa de reportes ciudadanos geolocalizados"></div>
                </div>
            </div>

            <div class="fila entre mb-3">
                <h2 class="mb-0" style="font-size:1.25rem">
                    {{ $total }} {{ $total === 1 ? 'reporte encontrado' : 'reportes encontrados' }}
                </h2>
                <span class="pequeno suave">Los más recientes aparecen primero</span>
            </div>

            @if ($reportes->isEmpty())
                <div class="vacio">
                    <div class="vacio__icono" aria-hidden="true">🔍</div>
                    <h3>No encontramos reportes con esos filtros</h3>
                    <p>Prueba con otra categoría, barrio o palabra de búsqueda. También puedes registrar un nuevo caso.</p>
                    <div class="fila" style="justify-content:center">
                        <a href="{{ route('reportes.index') }}" class="boton boton--contorno">Quitar filtros</a>
                        <a href="{{ route('reportes.create') }}" class="boton boton--primario">Crear un reporte</a>
                    </div>
                </div>
            @else
                <div class="grid grid--3">
                    @foreach ($reportes as $reporte)
                        <x-reporte-card :reporte="$reporte" />
                    @endforeach
                </div>

                {{ $reportes->links('pagination.loja') }}
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/mapa.js') }}?v=1.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            LojaConectaMapas.iniciarReportes(document.getElementById('mapaReportes'));
        });
    </script>
@endpush
