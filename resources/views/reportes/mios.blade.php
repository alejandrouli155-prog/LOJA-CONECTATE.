@extends('layouts.app')

@section('titulo', 'Mis reportes · Loja Conecta')

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <span>Mis reportes</span>
            </nav>
            <div class="cabecera-pagina__fila">
                <div>
                    <span class="eyebrow">Panel ciudadano</span>
                    <h1>Hola, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} 👋</h1>
                    <p class="subtitulo">Este es el historial de los problemas que has reportado en tu ciudad.</p>
                </div>
                <a href="{{ route('reportes.create') }}" class="boton boton--primario">➕ Nuevo reporte</a>
            </div>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            <div class="stat-grid mb-4">
                <div class="stat stat--destacado">
                    <div class="stat__etiqueta">📋 Total de reportes</div>
                    <div class="stat__valor">{{ $resumen['total'] }}</div>
                    <div class="stat__nota">Casos registrados con tu cuenta</div>
                </div>
                <div class="stat">
                    <div class="stat__etiqueta">🕓 Pendientes</div>
                    <div class="stat__valor">{{ $resumen['pendientes'] }}</div>
                    <div class="stat__nota">En espera de revisión</div>
                </div>
                <div class="stat">
                    <div class="stat__etiqueta">🛠️ En proceso</div>
                    <div class="stat__valor">{{ $resumen['en_proceso'] }}</div>
                    <div class="stat__nota">Siendo atendidos</div>
                </div>
                <div class="stat">
                    <div class="stat__etiqueta">✅ Resueltos</div>
                    <div class="stat__valor">{{ $resumen['resueltos'] }}</div>
                    <div class="stat__nota">Problemas solucionados</div>
                </div>
            </div>

            @if ($reportes->isEmpty())
                <div class="vacio">
                    <div class="vacio__icono" aria-hidden="true">📝</div>
                    <h3>Aún no has creado reportes</h3>
                    <p>Cuando veas un problema en tu barrio, regístralo aquí. Tu aviso queda documentado y con seguimiento.</p>
                    <a href="{{ route('reportes.create') }}" class="boton boton--primario">Crear mi primer reporte</a>
                </div>
            @else
                <div class="fila entre mb-3">
                    <h2 class="mb-0" style="font-size:1.25rem">Historial de mis reportes</h2>
                    <a href="{{ route('reportes.index') }}" class="pequeno">Ver todos los reportes de la ciudad →</a>
                </div>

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
