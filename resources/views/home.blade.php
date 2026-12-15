@extends('layouts.app')

@section('titulo', 'Loja Conecta · Reporta los problemas de tu barrio en Loja')

@section('content')
    <section class="hero">
        <div class="hero__fondo" aria-hidden="true"></div>
        <div class="contenedor hero__interior">
            <div class="hero__rejilla">
                <div>
                    <span class="eyebrow eyebrow--claro">📍 Plataforma ciudadana de Loja, Ecuador</span>
                    <h1>Tu barrio habla.<br><em>Loja responde.</em></h1>
                    <p class="hero__texto">
                        Reporta basura acumulada, luminarias dañadas, calles deterioradas o espacios públicos
                        descuidados en menos de un minuto. Sigue el estado de cada caso y ayuda a construir
                        una ciudad más limpia, segura y conectada.
                    </p>
                    <div class="hero__acciones">
                        <a href="{{ route('reportes.create') }}" class="boton boton--ambar">
                            ➕ Reportar un problema
                        </a>
                        <a href="{{ route('reportes.index') }}" class="boton boton--claro">
                            Explorar reportes
                        </a>
                    </div>
                    <div class="hero__confianza">
                        <div>
                            <strong>{{ number_format($estadisticas['reportes']) }}</strong>
                            <span>reportes registrados</span>
                        </div>
                        <div>
                            <strong>{{ number_format($estadisticas['resueltos']) }}</strong>
                            <span>casos resueltos</span>
                        </div>
                        <div>
                            <strong>{{ number_format($estadisticas['ciudadanos']) }}</strong>
                            <span>vecinos conectados</span>
                        </div>
                    </div>
                </div>

                <aside class="hero__panel" aria-label="Últimos reportes registrados">
                    <div class="hero__panel-cabecera">
                        <span><span class="punto"></span>Actividad reciente</span>
                        <span>{{ now()->translatedFormat('d M') }}</span>
                    </div>

                    @forelse ($ultimosReportes->take(3) as $reporte)
                        <div class="mini-reporte">
                            <span class="mini-reporte__icono" aria-hidden="true">{{ $reporte->categoria->icono() }}</span>
                            <div>
                                <div class="mini-reporte__titulo">{{ \Illuminate\Support\Str::limit($reporte->titulo, 46) }}</div>
                                <div class="mini-reporte__meta">{{ $reporte->barrio }} · {{ $reporte->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="mini-reporte__estado">{{ $reporte->estado->label() }}</span>
                        </div>
                    @empty
                        <div class="mini-reporte">
                            <span class="mini-reporte__icono" aria-hidden="true">🌱</span>
                            <div>
                                <div class="mini-reporte__titulo">Aún no hay reportes</div>
                                <div class="mini-reporte__meta">Sé la primera persona en reportar</div>
                            </div>
                        </div>
                    @endforelse

                    <div class="hero__panel-pie">
                        <span>Reportes públicos y verificables</span>
                        <a href="{{ route('reportes.index') }}">Ver todos →</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <div class="franja-kpis">
        <div class="contenedor franja-kpis__rejilla">
            <div class="kpi">
                <span class="kpi__icono" aria-hidden="true">📋</span>
                <div>
                    <div class="kpi__valor">{{ number_format($estadisticas['reportes']) }}</div>
                    <div class="kpi__etiqueta">Reportes ciudadanos</div>
                </div>
            </div>
            <div class="kpi">
                <span class="kpi__icono" aria-hidden="true">🛠️</span>
                <div>
                    <div class="kpi__valor">{{ number_format($estadisticas['en_proceso']) }}</div>
                    <div class="kpi__etiqueta">En proceso de atención</div>
                </div>
            </div>
            <div class="kpi">
                <span class="kpi__icono" aria-hidden="true">✅</span>
                <div>
                    <div class="kpi__valor">{{ number_format($estadisticas['resueltos']) }}</div>
                    <div class="kpi__etiqueta">Problemas resueltos</div>
                </div>
            </div>
            <div class="kpi">
                <span class="kpi__icono" aria-hidden="true">🏘️</span>
                <div>
                    <div class="kpi__valor">{{ number_format($estadisticas['barrios']) }}</div>
                    <div class="kpi__etiqueta">Barrios con reportes</div>
                </div>
            </div>
        </div>
    </div>

    <section class="seccion" id="acerca">
        <div class="contenedor">
            <div class="seccion__cabecera">
                <span class="eyebrow">La necesidad que resolvemos</span>
                <h2 class="titulo-seccion">Los problemas del barrio no desaparecen solos</h2>
                <p class="subtitulo">
                    En muchos sectores de Loja la basura se acumula, las luminarias fallan y las calles se
                    deterioran. Cuando no existe un canal claro para reportarlo, los casos se pierden entre
                    llamadas, mensajes y publicaciones que nadie da seguimiento.
                </p>
            </div>

            <div class="duelo">
                <div class="bloque-problema">
                    <div class="bloque-problema__icono" aria-hidden="true">😕</div>
                    <h3>Hoy: reportar es complicado</h3>
                    <p class="suave pequeno">La ciudadanía no sabe a quién acudir ni qué pasa después de avisar.</p>
                    <ul class="lista-marcada">
                        <li>Llamadas y oficios sin respuesta ni constancia.</li>
                        <li>Reportes por redes sociales que se pierden en el feed.</li>
                        <li>Falta de seguimiento: nadie sabe si el caso avanza.</li>
                        <li>Información dispersa y sin ubicación exacta.</li>
                    </ul>
                </div>

                <div class="bloque-problema bloque-problema--solucion">
                    <div class="bloque-problema__icono" aria-hidden="true">💚</div>
                    <h3>Con Loja Conecta: un solo canal</h3>
                    <p class="pequeno" style="color:#b9d2c7">Un registro público, con evidencia y seguimiento transparente.</p>
                    <ul class="lista-marcada">
                        <li>Reporta en menos de un minuto, con foto y ubicación.</li>
                        <li>Cada caso recibe un código único de seguimiento.</li>
                        <li>Consulta el estado: pendiente, en proceso o resuelto.</li>
                        <li>El equipo administrador gestiona y actualiza cada reporte.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion seccion--crema">
        <div class="contenedor">
            <div class="seccion__cabecera seccion__cabecera--centrada">
                <span class="eyebrow">Así de simple</span>
                <h2 class="titulo-seccion">Tres pasos para mejorar tu barrio</h2>
                <p class="subtitulo">Sin trámites largos ni filas. Todo desde tu teléfono o computadora.</p>
            </div>

            <div class="grid grid--3 grid--pasos">
                <div class="paso">
                    <span class="paso__numero">PASO 01</span>
                    <div class="paso__icono" aria-hidden="true">👤</div>
                    <h3>Crea tu cuenta</h3>
                    <p class="suave pequeno mb-0">Regístrate con tu correo en pocos segundos. Tus datos se guardan de forma segura y solo se usan para dar seguimiento a tus reportes.</p>
                </div>
                <div class="paso">
                    <span class="paso__numero">PASO 02</span>
                    <div class="paso__icono" aria-hidden="true">📸</div>
                    <h3>Reporta con evidencia</h3>
                    <p class="suave pequeno mb-0">Describe el problema, indica el barrio y la dirección, adjunta una foto y marca la ubicación exacta en el mapa.</p>
                </div>
                <div class="paso">
                    <span class="paso__numero">PASO 03</span>
                    <div class="paso__icono" aria-hidden="true">🔔</div>
                    <h3>Sigue la atención</h3>
                    <p class="suave pequeno mb-0">Consulta el historial de tu reporte y revisa cuándo pasa a "en proceso" y cuándo se resuelve. Transparencia de principio a fin.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor">
            <div class="seccion__cabecera fila entre" style="max-width:none;align-items:flex-end">
                <div style="max-width:600px">
                    <span class="eyebrow">Categorías</span>
                    <h2 class="titulo-seccion mb-0">¿Qué puedes reportar?</h2>
                </div>
                <a href="{{ route('reportes.index') }}" class="boton boton--contorno boton--sm">Ver todos los reportes</a>
            </div>

            <div class="grid grid--4">
                @foreach ($porCategoria as $fila)
                    <a href="{{ route('reportes.index', ['categoria' => $fila['categoria']->value]) }}" class="categoria-item">
                        <span class="categoria-item__icono" aria-hidden="true">{{ $fila['categoria']->icono() }}</span>
                        <span>
                            <span class="categoria-item__nombre">{{ $fila['categoria']->label() }}</span>
                            <span class="categoria-item__conteo">{{ $fila['total'] }} {{ $fila['total'] === 1 ? 'reporte' : 'reportes' }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="seccion seccion--crema">
        <div class="contenedor">
            <div class="seccion__cabecera fila entre" style="max-width:none;align-items:flex-end">
                <div style="max-width:620px">
                    <span class="eyebrow">Comunidad activa</span>
                    <h2 class="titulo-seccion mb-0">Últimos reportes de la ciudad</h2>
                    <p class="subtitulo mt-1">Casos reales registrados por vecinos de distintos barrios de Loja.</p>
                </div>
                <a href="{{ route('reportes.index') }}" class="boton boton--contorno boton--sm">Explorar todos →</a>
            </div>

            @if ($ultimosReportes->isEmpty())
                <div class="vacio">
                    <div class="vacio__icono" aria-hidden="true">🌱</div>
                    <h3>Todavía no hay reportes</h3>
                    <p>Sé la primera persona en reportar un problema de tu barrio y activa la red ciudadana.</p>
                    <a href="{{ route('reportes.create') }}" class="boton boton--primario">Crear el primer reporte</a>
                </div>
            @else
                <div class="grid grid--3">
                    @foreach ($ultimosReportes as $reporte)
                        <x-reporte-card :reporte="$reporte" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor">
            <div class="tarjeta" style="background:linear-gradient(150deg,var(--verde-800),var(--verde-900));border:0;overflow:hidden;position:relative">
                <div class="tarjeta__cuerpo" style="padding:clamp(2rem,5vw,3.5rem);display:flex;align-items:center;justify-content:space-between;gap:2rem;flex-wrap:wrap;position:relative;z-index:1">
                    <div style="max-width:560px">
                        <span class="eyebrow eyebrow--claro">Súmate</span>
                        <h2 style="color:#fff">Una ciudad se construye con pequeños reportes.</h2>
                        <p style="color:#c3dbd0;margin-bottom:0">
                            Tu aviso puede evitar un accidente, recuperar un parque o mejorar el alumbrado de toda
                            una cuadra. Regístrate gratis y empieza hoy.
                        </p>
                    </div>
                    <div class="fila">
                        <a href="{{ route('registro') }}" class="boton boton--ambar">Crear mi cuenta gratis</a>
                        <a href="{{ route('reportes.create') }}" class="boton boton--claro">Reportar ahora</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
