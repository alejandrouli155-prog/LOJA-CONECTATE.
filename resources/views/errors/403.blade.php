@extends('layouts.app')

@section('titulo', 'Acceso restringido · Loja Conecta')

@section('content')
    <section class="seccion" style="min-height:60vh;display:grid;place-items:center">
        <div class="contenedor texto-centro" style="max-width:560px">
            <div class="vacio__icono" aria-hidden="true" style="font-size:2rem">🔒</div>
            <span class="eyebrow">Error 403</span>
            <h1 style="font-size:2rem">Esta sección es privada</h1>
            <p class="subtitulo mb-4">
                El área de administración está reservada para el equipo de Loja Conecta.
                Si crees que deberías tener acceso, inicia sesión con una cuenta autorizada.
            </p>
            <div class="fila" style="justify-content:center">
                <a href="{{ route('home') }}" class="boton boton--primario">Volver al inicio</a>
                @guest
                    <a href="{{ route('login') }}" class="boton boton--contorno">Iniciar sesión</a>
                @endguest
            </div>
        </div>
    </section>
@endsection
