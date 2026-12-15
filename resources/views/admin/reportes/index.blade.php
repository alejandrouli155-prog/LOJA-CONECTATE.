@extends('layouts.app')

@section('titulo', 'Bandeja de reportes · Administración · Loja Conecta')

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('admin.dashboard') }}">Administración</a>
                <span aria-hidden="true">/</span>
                <span>Reportes</span>
            </nav>
            <span class="eyebrow">Gestión de casos</span>
            <h1>Bandeja de reportes</h1>
            <p class="subtitulo">Filtra, revisa y actualiza el estado de los reportes ciudadanos.</p>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            @include('admin._nav')

            <div class="filtros-activos mb-3">
                <a href="{{ route('admin.reportes.index') }}" class="chip {{ ! $filtros['estado'] ? 'activo' : '' }}">
                    Todos los estados
                </a>
                @foreach ($estados as $estado)
                    <a href="{{ route('admin.reportes.index', array_filter(['estado' => $estado->value])) }}"
                       class="chip {{ $filtros['estado'] === $estado->value ? 'activo' : '' }}">
                        {{ $estado->icono() }} {{ $estado->label() }} · {{ $resumen[$estado->value] }}
                    </a>
                @endforeach
            </div>

            <div class="panel-filtros">
                <form method="GET" action="{{ route('admin.reportes.index') }}" role="search">
                    <div class="campo">
                        <label class="campo__label" for="buscar">Buscar</label>
                        <input class="input" type="search" id="buscar" name="buscar" value="{{ $filtros['buscar'] }}"
                               placeholder="Código, título o dirección…">
                    </div>
                    <div class="campo">
                        <label class="campo__label" for="categoria">Categoría</label>
                        <select class="select" id="categoria" name="categoria">
                            <option value="">Todas</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->value }}" @selected($filtros['categoria'] === $categoria->value)>{{ $categoria->label() }}</option>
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
                    <div class="campo">
                        <label class="campo__label" for="estado">Estado</label>
                        <select class="select" id="estado" name="estado">
                            <option value="">Todos</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->value }}" @selected($filtros['estado'] === $estado->value)>{{ $estado->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="panel-filtros__acciones">
                        <button type="submit" class="boton boton--primario">Filtrar</button>
                        @if (array_filter($filtros))
                            <a href="{{ route('admin.reportes.index') }}" class="boton boton--fantasma">Limpiar</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="tarjeta">
                <div class="tabla-envoltura" style="border:0;border-radius:0">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Reporte</th>
                                <th>Ciudadano</th>
                                <th>Fecha</th>
                                <th>Estado actual</th>
                                <th>Cambiar estado</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reportes as $reporte)
                                <tr>
                                    <td><span class="codigo">{{ $reporte->codigo }}</span></td>
                                    <td style="max-width:320px">
                                        <span class="tabla__titulo">{{ \Illuminate\Support\Str::limit($reporte->titulo, 60) }}</span>
                                        <span class="tabla__sub">{{ $reporte->categoria->icono() }} {{ $reporte->categoria->label() }} · {{ $reporte->barrio }}</span>
                                    </td>
                                    <td class="pequeno">{{ $reporte->user->name }}</td>
                                    <td class="pequeno">{{ $reporte->created_at->format('d/m/Y') }}</td>
                                    <td><span class="badge {{ $reporte->estado->badge() }}">{{ $reporte->estado->label() }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.reportes.estado', $reporte) }}" class="fila-estado">
                                            @csrf
                                            @method('PATCH')
                                            <select name="estado" class="select" aria-label="Cambiar estado del reporte {{ $reporte->codigo }}">
                                                @foreach ($estados as $estado)
                                                    <option value="{{ $estado->value }}" @selected($reporte->estado === $estado)>{{ $estado->label() }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="boton boton--primario boton--sm">Guardar</button>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.reportes.show', $reporte) }}" class="boton boton--contorno boton--sm">Ver</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="texto-centro suave" style="padding:2rem">
                                        No hay reportes que coincidan con los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $reportes->links('pagination.loja') }}
        </div>
    </section>
@endsection
