@extends('layouts.app')

@section('titulo', 'Acerca del proyecto · Loja Conecta')
@section('descripcion', 'Conoce la necesidad social que motivó Loja Conecta y cómo la plataforma ayuda a los ciudadanos de Loja a reportar y seguir la atención de los problemas de su barrio.')

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <span>Acerca del proyecto</span>
            </nav>
            <span class="eyebrow">Nuestra razón de ser</span>
            <h1>Acerca de Loja Conecta</h1>
            <p class="subtitulo" style="max-width:720px">
                Una plataforma ciudadana creada para que cualquier vecino de Loja pueda reportar un problema
                de su barrio, documentarlo con evidencia y darle seguimiento hasta que sea atendido.
            </p>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor">
            <div class="grid grid--2" style="align-items:start;gap:2.5rem">
                <div>
                    <span class="eyebrow">1. La necesidad social</span>
                    <h2 class="titulo-seccion">Problemas reales que hoy no tienen un canal claro</h2>
                    <p class="suave">
                        En distintos barrios de Loja es común encontrar basura acumulada en esquinas y quebradas,
                        luminarias que no encienden, calles con baches profundos y parques con juegos infantiles
                        deteriorados. Estos problemas afectan la salud, la seguridad y la convivencia.
                    </p>
                    <p class="suave">
                        El inconveniente no siempre es la falta de interés de las autoridades, sino la
                        <strong>ausencia de un canal único, ordenado y verificable</strong> para recibir los avisos
                        ciudadanos. Cuando el reporte se hace por una llamada, un mensaje o una red social, se pierde
                        la ubicación exacta, la evidencia y la posibilidad de saber qué ocurrió después.
                    </p>
                    <ul class="lista-marcada" style="margin-top:1.25rem">
                        <li>El ciudadano no sabe a qué dependencia acudir ni cómo dar seguimiento.</li>
                        <li>Los casos se duplican o se pierden por falta de registro.</li>
                        <li>No existe evidencia fotográfica ni ubicación precisa del problema.</li>
                        <li>La comunidad no puede conocer si el caso fue atendido.</li>
                    </ul>
                </div>

                <div class="tarjeta" style="padding:1.75rem">
                    <span class="eyebrow">Datos de contexto</span>
                    <h3 class="mb-3">Loja, una ciudad que participa</h3>
                    <div class="dato">
                        <span class="dato__icono" aria-hidden="true">🏘️</span>
                        <div>
                            <div class="dato__label">Territorio</div>
                            <div class="dato__valor">Cantón Loja, provincia de Loja, Ecuador</div>
                        </div>
                    </div>
                    <div class="dato">
                        <span class="dato__icono" aria-hidden="true">👥</span>
                        <div>
                            <div class="dato__label">Público objetivo</div>
                            <div class="dato__valor">Ciudadanía en general, comités barriales y equipos municipales</div>
                        </div>
                    </div>
                    <div class="dato">
                        <span class="dato__icono" aria-hidden="true">🎯</span>
                        <div>
                            <div class="dato__label">Objetivo</div>
                            <div class="dato__valor">Canalizar reportes y hacer visible la atención de cada caso</div>
                        </div>
                    </div>
                    <div class="dato">
                        <span class="dato__icono" aria-hidden="true">📱</span>
                        <div>
                            <div class="dato__label">Acceso</div>
                            <div class="dato__valor">Aplicación web adaptable a celulares, sin instalar nada</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion seccion--crema">
        <div class="contenedor">
            <div class="seccion__cabecera seccion__cabecera--centrada">
                <span class="eyebrow">2. Nuestra solución</span>
                <h2 class="titulo-seccion">Un reporte, un código, un seguimiento</h2>
                <p class="subtitulo">Loja Conecta convierte un aviso informal en un caso documentado y rastreable.</p>
            </div>

            <div class="grid grid--3">
                <div class="tarjeta tarjeta__cuerpo">
                    <div class="paso__icono" aria-hidden="true">📝</div>
                    <h3>Registro con evidencia</h3>
                    <p class="suave pequeno mb-0">Cada reporte incluye título, categoría, descripción, barrio, dirección, referencia, fotografía y coordenadas tomadas desde el mapa.</p>
                </div>
                <div class="tarjeta tarjeta__cuerpo">
                    <div class="paso__icono" aria-hidden="true">🔎</div>
                    <h3>Seguimiento transparente</h3>
                    <p class="suave pequeno mb-0">El caso recibe un código único (por ejemplo LC-2026-0007) y un historial con cada cambio de estado y las observaciones del equipo administrador.</p>
                </div>
                <div class="tarjeta tarjeta__cuerpo">
                    <div class="paso__icono" aria-hidden="true">🗺️</div>
                    <h3>Mapa ciudadano</h3>
                    <p class="suave pequeno mb-0">Todos los reportes se geolocalizan en un mapa interactivo para identificar zonas con mayor incidencia y priorizar la atención.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor">
            <div class="seccion__cabecera">
                <span class="eyebrow">3. Funcionalidades</span>
                <h2 class="titulo-seccion">Qué puedes hacer en la plataforma</h2>
            </div>

            <div class="grid grid--2">
                <div class="tarjeta">
                    <div class="panel__cabecera"><h3>Para la ciudadanía</h3><span class="badge badge--resuelto">Público</span></div>
                    <div class="panel__cuerpo">
                        <ul class="lista-marcada">
                            <li>Registro e inicio de sesión con correo y contraseña.</li>
                            <li>Creación de reportes con fotografía y ubicación en el mapa.</li>
                            <li>Historial personal de todos los reportes realizados.</li>
                            <li>Consulta del estado: pendiente, en proceso, resuelto o rechazado.</li>
                            <li>Explorador público con filtros por categoría, estado y barrio.</li>
                            <li>Mapa interactivo con todos los casos geolocalizados.</li>
                        </ul>
                    </div>
                </div>
                <div class="tarjeta">
                    <div class="panel__cabecera"><h3>Para el equipo administrador</h3><span class="badge badge--admin">Privado</span></div>
                    <div class="panel__cuerpo">
                        <ul class="lista-marcada">
                            <li>Panel con indicadores de reportes, estados y usuarios.</li>
                            <li>Bandeja de reportes con búsqueda y filtros.</li>
                            <li>Cambio de estado con observación registrada en el historial.</li>
                            <li>Estadísticas por categoría, barrio y últimos siete días.</li>
                            <li>Seguimiento completo de cada caso reportado.</li>
                            <li>Acceso protegido por rol de administrador.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion seccion--crema">
        <div class="contenedor">
            <div class="grid grid--2" style="gap:2.5rem;align-items:start">
                <div>
                    <span class="eyebrow">4. Impacto esperado</span>
                    <h2 class="titulo-seccion">De la queja al cambio verificable</h2>
                    <p class="suave">
                        Cuando la información se registra y se hace pública, la atención deja de depender de la
                        memoria o de la insistencia de una persona. Los comités barriales pueden priorizar
                        necesidades con datos, y la ciudadanía puede exigir resultados con evidencia.
                    </p>
                    <ul class="lista-marcada">
                        <li>Menos tiempo entre el aviso y la atención del problema.</li>
                        <li>Datos para priorizar obras y servicios por barrio.</li>
                        <li>Mayor confianza entre ciudadanía e instituciones.</li>
                        <li>Participación ciudadana simple, desde cualquier dispositivo.</li>
                    </ul>
                </div>
                <div class="tarjeta" style="padding:1.75rem">
                    <span class="eyebrow">Tecnología</span>
                    <h3 class="mb-2">Construida con herramientas profesionales</h3>
                    <p class="suave pequeno">Aplicación web con autenticación segura, base de datos relacional y despliegue en la nube.</p>
                    <div class="fila mt-2">
                        <span class="chip">Laravel 13</span>
                        <span class="chip">MySQL</span>
                        <span class="chip">HTML5</span>
                        <span class="chip">CSS3</span>
                        <span class="chip">JavaScript</span>
                        <span class="chip">Leaflet + OpenStreetMap</span>
                    </div>
                    <div class="aviso-destacado mt-3">
                        <span class="aviso-destacado__icono" aria-hidden="true">🔒</span>
                        <div>
                            <strong>Privacidad y seguridad.</strong>
                            Las contraseñas se almacenan cifradas con bcrypt y cada usuario solo puede gestionar
                            los reportes creados con su propia cuenta.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor texto-centro">
            <span class="eyebrow">Empecemos</span>
            <h2 class="titulo-seccion">Tu barrio merece ser escuchado</h2>
            <p class="subtitulo" style="max-width:560px;margin:0 auto 1.5rem">
                Crea tu cuenta gratis y registra el primer problema que veas al salir de casa.
                Un pequeño reporte puede mejorar la vida de toda una cuadra.
            </p>
            <div class="fila" style="justify-content:center">
                <a href="{{ route('registro') }}" class="boton boton--primario">Crear mi cuenta</a>
                <a href="{{ route('reportes.index') }}" class="boton boton--contorno">Ver reportes de la ciudad</a>
            </div>
        </div>
    </section>
@endsection
