@extends('layouts.app')

@section('titulo', 'Página no encontrada · Loja Conecta')

@section('content')
    <section class="seccion" style="min-height:60vh;display:grid;place-items:center">
        <div class="contenedor texto-centro" style="max-width:560px">
            <div class="vacio__icono" aria-hidden="true" style="font-size:2rem">🧭</div>
            <span class="eyebrow">Error 404</span>
            <h1 style="font-size:2rem">No encontramos esta página</h1>
            <p class="subtitulo mb-4">
                Puede que el enlace esté roto o que el reporte ya no esté disponible.
                Vuelve al inicio o explora los reportes de la ciudad.
            </p>
            <div class="fila" style="justify-content:center">
                <a href="{{ route('home') }}" class="boton boton--primario">Ir al inicio</a>
                <a href="{{ route('reportes.index') }}" class="boton boton--contorno">Ver reportes</a>
            </div>
        </div>
    </section>
@endsection
