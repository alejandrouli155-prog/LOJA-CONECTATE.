<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a6147">
    <title>@yield('titulo', 'Loja Conecta · Reportes ciudadanos de Loja')</title>
    <meta name="description" content="@yield('descripcion', 'Loja Conecta es la plataforma ciudadana para reportar basura acumulada, luminarias dañadas, calles deterioradas y otros problemas de tu barrio en Loja, Ecuador.')">
    <meta property="og:title" content="@yield('titulo', 'Loja Conecta · Reportes ciudadanos')">
    <meta property="og:description" content="Reporta los problemas de tu barrio y sigue su atención en tiempo real. Una herramienta ciudadana para una Loja más limpia, segura y conectada.">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=1.0">
    @stack('head')
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido principal</a>

<header class="cabecera">
    <div class="contenedor cabecera__fila">
        <a href="{{ route('home') }}" class="logo" aria-label="Loja Conecta, ir al inicio">
            <x-logo />
        </a>

        <button class="nav__boton" type="button" id="botonMenu" aria-expanded="false" aria-controls="menuPrincipal" aria-label="Abrir menú">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <nav class="nav" id="menuPrincipal" aria-label="Navegación principal">
            <div class="nav__enlaces">
                <a href="{{ route('home') }}" class="nav__enlace {{ request()->routeIs('home') ? 'activo' : '' }}">Inicio</a>
                <a href="{{ route('reportes.index') }}" class="nav__enlace {{ request()->routeIs('reportes.index', 'reportes.show') ? 'activo' : '' }}">Reportes</a>
                <a href="{{ route('acerca') }}" class="nav__enlace {{ request()->routeIs('acerca') ? 'activo' : '' }}">Acerca de</a>
                @auth
                    <a href="{{ route('mis-reportes') }}" class="nav__enlace {{ request()->routeIs('mis-reportes') ? 'activo' : '' }}">Mis reportes</a>
                    @if (auth()->user()->esAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav__enlace {{ request()->routeIs('admin.*') ? 'activo' : '' }}">Administración</a>
                    @endif
                @endauth
            </div>

            <div class="nav__acciones">
                @auth
                    <a href="{{ route('reportes.create') }}" class="boton boton--primario boton--sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        Nuevo reporte
                    </a>
                    <details class="menu-usuario">
                        <summary>
                            <span class="avatar">{{ auth()->user()->iniciales() }}</span>
                            <span class="menu-usuario__nombre-texto">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="menu-usuario__panel">
                            <div class="menu-usuario__cabecera">
                                <div class="menu-usuario__nombre">{{ auth()->user()->name }}</div>
                                <div class="menu-usuario__correo">{{ auth()->user()->email }}</div>
                                @if (auth()->user()->esAdmin())
                                    <span class="badge badge--admin mt-1">Administrador</span>
                                @else
                                    <span class="badge badge--resuelto mt-1">Ciudadano</span>
                                @endif
                            </div>
                            <a href="{{ route('mis-reportes') }}" class="menu-usuario__opcion">📋 Mis reportes</a>
                            <a href="{{ route('reportes.create') }}" class="menu-usuario__opcion">➕ Crear reporte</a>
                            @if (auth()->user()->esAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="menu-usuario__opcion">🛠️ Panel administrativo</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="menu-usuario__opcion menu-usuario__opcion--salir">↩ Cerrar sesión</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="boton boton--contorno boton--sm">Ingresar</a>
                    <a href="{{ route('registro') }}" class="boton boton--primario boton--sm">Crear cuenta</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main id="contenido">
    @if ($errors->any() && !View::hasSection('ocultar_alertas'))
        <div class="contenedor" style="padding-top:1.25rem">
            <div class="alertas">
                <div class="alerta alerta--error" role="alert">
                    <span class="alerta__icono" aria-hidden="true">⚠️</span>
                    <div>
                        <strong>Revisa la información ingresada.</strong>
                        <ul style="margin-top:.25rem;font-size:.85rem">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="pie">
    <div class="contenedor">
        <div class="pie__rejilla">
            <div>
                <a href="{{ route('home') }}" class="logo">
                    <x-logo />
                </a>
                <p class="pie__texto">Plataforma ciudadana para reportar problemas del barrio y dar seguimiento a su atención en el cantón Loja. Hecha por y para la comunidad.</p>
            </div>
            <div>
                <h4>Plataforma</h4>
                <ul class="pie__enlaces">
                    <li><a href="{{ route('home') }}">Inicio</a></li>
                    <li><a href="{{ route('reportes.index') }}">Explorar reportes</a></li>
                    <li><a href="{{ route('acerca') }}">Acerca del proyecto</a></li>
                </ul>
            </div>
            <div>
                <h4>Participa</h4>
                <ul class="pie__enlaces">
                    <li><a href="{{ route('reportes.create') }}">Crear un reporte</a></li>
                    <li><a href="{{ route('mis-reportes') }}">Mis reportes</a></li>
                    @guest
                        <li><a href="{{ route('registro') }}">Crear una cuenta</a></li>
                        <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                    @endguest
                </ul>
            </div>
            <div>
                <h4>Contacto</h4>
                <ul class="pie__enlaces">
                    <li>Loja, Ecuador</li>
                    <li>ciudadania@lojaconecta.ec</li>
                    <li>Lun a vie · 08:00 a 17:00</li>
                </ul>
            </div>
        </div>
        <div class="pie__final">
            <span>© {{ date('Y') }} Loja Conecta · Proyecto de vinculación con la comunidad.</span>
            <div class="pie__tecnologias">
                <span>Laravel 13</span>
                <span>MySQL</span>
                <span>HTML · CSS · JS</span>
                <span>Leaflet + OSM</span>
            </div>
        </div>
    </div>
</footer>

@if (session('exito'))
    <div class="toast" id="toast" role="status">
        <span aria-hidden="true">✅</span>
        <span>{{ session('exito') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;color:inherit;cursor:pointer;font-size:1rem;margin-left:.4rem" aria-label="Cerrar aviso">✕</button>
    </div>
@endif

@if (session('error'))
    <div class="toast toast--error" id="toast" role="alert">
        <span aria-hidden="true">⚠️</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

<script src="{{ asset('js/app.js') }}?v=1.0"></script>
@stack('scripts')
</body>
</html>
