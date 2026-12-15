@extends('layouts.app')

@section('titulo', 'Crear un reporte · Loja Conecta')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@section('content')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <nav class="migas" aria-label="Ruta de navegación">
                <a href="{{ route('home') }}">Inicio</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('reportes.index') }}">Reportes</a>
                <span aria-hidden="true">/</span>
                <span>Nuevo reporte</span>
            </nav>
            <span class="eyebrow">Nuevo reporte ciudadano</span>
            <h1>Cuéntanos qué está pasando</h1>
            <p class="subtitulo" style="max-width:680px">
                Mientras más detalles incluyas, más fácil será atender el problema. La información que registres
                será pública para que la comunidad pueda consultarla.
            </p>
        </div>
    </section>

    <section class="seccion seccion--compacta">
        <div class="contenedor">
            <form method="POST" action="{{ route('reportes.store') }}" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="detalle">
                    <div class="detalle__principal">
                        <div class="tarjeta">
                            <div class="panel__cabecera">
                                <h2>1. ¿Qué problema quieres reportar?</h2>
                                <span class="badge badge--suave">Obligatorio</span>
                            </div>
                            <div class="panel__cuerpo">
                                <div class="campo {{ $errors->has('categoria') ? 'campo--error' : '' }}">
                                    <span class="campo__label">Categoría del problema</span>
                                    <div class="categorias-selector">
                                        @foreach ($categorias as $categoria)
                                            <label class="categoria-opcion">
                                                <input type="radio" name="categoria" value="{{ $categoria->value }}"
                                                       @checked(old('categoria', 'basura') === $categoria->value)>
                                                <span>
                                                    <em aria-hidden="true">{{ $categoria->icono() }}</em>
                                                    {{ $categoria->label() }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('categoria')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="campo {{ $errors->has('titulo') ? 'campo--error' : '' }}">
                                    <label class="campo__label" for="titulo">Título del reporte <span class="obligatorio">*</span></label>
                                    <input class="input" type="text" id="titulo" name="titulo" value="{{ old('titulo') }}"
                                           maxlength="150" placeholder="Ej: Basura acumulada frente al parque infantil" required>
                                    <span class="ayuda">Resume el problema en una frase clara.</span>
                                    @error('titulo')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="campo {{ $errors->has('descripcion') ? 'campo--error' : '' }}">
                                    <label class="campo__label" for="descripcion">Descripción detallada <span class="obligatorio">*</span></label>
                                    <textarea class="textarea" id="descripcion" name="descripcion" maxlength="2000" required
                                              data-contador="#contadorDescripcion"
                                              placeholder="Describe qué observas, desde cuándo ocurre y cómo afecta a los vecinos…">{{ old('descripcion') }}</textarea>
                                    <span class="ayuda">Mínimo 15 caracteres. <span id="contadorDescripcion">0 caracteres</span></span>
                                    @error('descripcion')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="tarjeta">
                            <div class="panel__cabecera">
                                <h2>2. ¿Dónde ocurre?</h2>
                                <span class="badge badge--suave">Ubicación</span>
                            </div>
                            <div class="panel__cuerpo">
                                <div class="campo__fila">
                                    <div class="campo {{ $errors->has('barrio') ? 'campo--error' : '' }}">
                                        <label class="campo__label" for="barrio">Barrio o sector <span class="obligatorio">*</span></label>
                                        <select class="select" id="barrio" name="barrio" required>
                                            <option value="">Selecciona el barrio</option>
                                            @foreach ($barrios as $barrio)
                                                <option value="{{ $barrio }}" @selected(old('barrio') === $barrio)>{{ $barrio }}</option>
                                            @endforeach
                                        </select>
                                        @error('barrio')
                                            <span class="error-campo">⚠ {{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="campo {{ $errors->has('direccion') ? 'campo--error' : '' }}">
                                        <label class="campo__label" for="direccion">Dirección o calle principal <span class="obligatorio">*</span></label>
                                        <input class="input" type="text" id="direccion" name="direccion" value="{{ old('direccion') }}"
                                               maxlength="200" placeholder="Ej: Av. Universitaria y Sucre" required>
                                        @error('direccion')
                                            <span class="error-campo">⚠ {{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="campo {{ $errors->has('referencia') ? 'campo--error' : '' }}">
                                    <label class="campo__label" for="referencia">Referencia adicional</label>
                                    <input class="input" type="text" id="referencia" name="referencia" value="{{ old('referencia') }}"
                                           maxlength="200" placeholder="Ej: frente a la tienda de la esquina, junto al poste 12">
                                    <span class="ayuda">Opcional. Ayuda a ubicar el punto exacto.</span>
                                    @error('referencia')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="campo">
                                    <span class="campo__label">Marca la ubicación en el mapa</span>
                                    <p class="ayuda mb-2">Haz clic sobre el mapa para colocar el pin. También puedes arrastrarlo para ajustarlo.</p>

                                    <div class="fila mb-2">
                                        <button type="button" class="boton boton--contorno boton--sm" id="usarUbicacion">
                                            📍 Usar mi ubicación actual
                                        </button>
                                        <span class="pequeno suave">Coordenadas: <span id="coordenadas">sin marcar</span></span>
                                    </div>

                                    <div class="mapa" id="mapaSelector"
                                         data-lat="{{ old('latitud') }}"
                                         data-lng="{{ old('longitud') }}"
                                         role="application"
                                         aria-label="Mapa para seleccionar la ubicación del problema"></div>

                                    <input type="hidden" name="latitud" id="latitud" value="{{ old('latitud') }}">
                                    <input type="hidden" name="longitud" id="longitud" value="{{ old('longitud') }}">

                                    @error('latitud')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                    @error('longitud')
                                        <span class="error-campo">⚠ {{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="tarjeta">
                            <div class="panel__cabecera">
                                <h2>3. Agrega una fotografía</h2>
                                <span class="badge badge--suave">Opcional</span>
                            </div>
                            <div class="panel__cuerpo">
                                <label class="subida-foto {{ $errors->has('foto') ? 'campo--error' : '' }}" for="inputFoto">
                                    <input type="file" id="inputFoto" name="foto" accept="image/jpeg,image/png,image/webp">
                                    <span class="subida-foto__icono" aria-hidden="true">📷</span>
                                    <span class="subida-foto__titulo">Haz clic para subir una foto</span>
                                    <span class="subida-foto__ayuda">JPG, PNG o WEBP · máximo 3 MB</span>
                                    <span class="subida-foto__ayuda" id="nombreFoto"></span>
                                </label>

                                <div class="foto-preview" id="fotoPreview">
                                    <img alt="Vista previa de la fotografía seleccionada">
                                </div>

                                @error('foto')
                                    <span class="error-campo">⚠ {{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="tarjeta">
                            <div class="panel__cuerpo">
                                <label class="checkbox {{ $errors->has('aceptar') ? 'campo--error' : '' }}">
                                    <input type="checkbox" name="aceptar" value="1" {{ old('aceptar') ? 'checked' : '' }} required>
                                    <span>
                                        Confirmo que la información es veraz y acepto que este reporte sea público.
                                        Entiendo que el equipo administrador podrá cambiar su estado y agregar
                                        observaciones de seguimiento.
                                    </span>
                                </label>
                                @error('aceptar')
                                    <span class="error-campo">⚠ {{ $message }}</span>
                                @enderror

                                <div class="fila mt-3">
                                    <button type="submit" class="boton boton--primario">Enviar reporte</button>
                                    <a href="{{ route('mis-reportes') }}" class="boton boton--fantasma">Cancelar</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <aside class="detalle__lateral">
                        <div class="tarjeta">
                            <div class="panel__cabecera"><h3>Antes de enviar</h3></div>
                            <div class="panel__cuerpo">
                                <ul class="lista-marcada">
                                    <li>Verifica que el problema no haya sido reportado antes.</li>
                                    <li>La foto debe mostrar claramente el problema.</li>
                                    <li>Usa una dirección conocida y agrega una referencia.</li>
                                    <li>Evita incluir datos personales de otras personas.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="tarjeta mt-3">
                            <div class="panel__cabecera"><h3>¿Qué pasa después?</h3></div>
                            <div class="panel__cuerpo">
                                <div class="dato">
                                    <span class="dato__icono" aria-hidden="true">1️⃣</span>
                                    <div>
                                        <div class="dato__valor">Recibimos tu reporte</div>
                                        <div class="pequeno suave">Recibe un código único de seguimiento.</div>
                                    </div>
                                </div>
                                <div class="dato">
                                    <span class="dato__icono" aria-hidden="true">2️⃣</span>
                                    <div>
                                        <div class="dato__valor">Se revisa y asigna</div>
                                        <div class="pequeno suave">El estado cambia a "en proceso".</div>
                                    </div>
                                </div>
                                <div class="dato">
                                    <span class="dato__icono" aria-hidden="true">3️⃣</span>
                                    <div>
                                        <div class="dato__valor">Se resuelve</div>
                                        <div class="pequeno suave">Verás el avance en el historial.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="aviso-destacado mt-3">
                            <span class="aviso-destacado__icono" aria-hidden="true">💡</span>
                            <div>Los reportes con foto y ubicación exacta se atienden más rápido.</div>
                        </div>
                    </aside>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="{{ asset('js/mapa.js') }}?v=1.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            LojaConectaMapas.iniciarSelector(document.getElementById('mapaSelector'));
        });
    </script>
@endpush
