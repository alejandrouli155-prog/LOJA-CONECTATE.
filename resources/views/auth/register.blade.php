@extends('layouts.app')

@section('titulo', 'Crear cuenta · Loja Conecta')

@section('content')
    <div class="auth">
        <div class="auth__panel">
            <div class="auth__caja">
                <span class="eyebrow">Únete a la red ciudadana</span>
                <h1>Crea tu cuenta</h1>
                <p class="auth__intro">Es gratis. Solo necesitas un correo para empezar a reportar y seguir tus casos.</p>

                <form method="POST" action="{{ route('registro.store') }}" novalidate>
                    @csrf

                    <div class="campo {{ $errors->has('name') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="name">Nombre completo <span class="obligatorio">*</span></label>
                        <input class="input" type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="María Fernanda Jaramillo" autocomplete="name" required autofocus>
                        @error('name')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo {{ $errors->has('email') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="email">Correo electrónico <span class="obligatorio">*</span></label>
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="tucorreo@ejemplo.com" autocomplete="email" required>
                        @error('email')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo__fila">
                        <div class="campo {{ $errors->has('telefono') ? 'campo--error' : '' }}">
                            <label class="campo__label" for="telefono">Teléfono</label>
                            <input class="input" type="text" id="telefono" name="telefono" value="{{ old('telefono') }}"
                                   placeholder="0999999999" autocomplete="tel">
                            @error('telefono')
                                <span class="error-campo">⚠ {{ $message }}</span>
                            @enderror
                        </div>

                        <div class="campo {{ $errors->has('barrio') ? 'campo--error' : '' }}">
                            <label class="campo__label" for="barrio">Tu barrio</label>
                            <select class="select" id="barrio" name="barrio">
                                <option value="">Selecciona tu barrio</option>
                                @foreach (\App\Models\Reporte::BARRIOS as $barrio)
                                    <option value="{{ $barrio }}" @selected(old('barrio') === $barrio)>{{ $barrio }}</option>
                                @endforeach
                            </select>
                            @error('barrio')
                                <span class="error-campo">⚠ {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="campo {{ $errors->has('password') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="password">Contraseña <span class="obligatorio">*</span></label>
                        <input class="input" type="password" id="password" name="password"
                               placeholder="Mínimo 8 caracteres, con letras y números" autocomplete="new-password" required>
                        @error('password')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo {{ $errors->has('password') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="password_confirmation">Confirma tu contraseña <span class="obligatorio">*</span></label>
                        <input class="input" type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Repite tu contraseña" autocomplete="new-password" required>
                    </div>

                    <div class="campo {{ $errors->has('terminos') ? 'campo--error' : '' }}">
                        <label class="checkbox">
                            <input type="checkbox" name="terminos" value="1" {{ old('terminos') ? 'checked' : '' }} required>
                            <span>Acepto que mis reportes sean públicos y que la información sea usada para gestionar los casos de mi comunidad.</span>
                        </label>
                        @error('terminos')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="boton boton--primario boton--bloque">Crear mi cuenta</button>
                </form>

                <p class="auth__pie">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
                </p>
            </div>
        </div>

        <aside class="auth__lateral">
            <a href="{{ route('home') }}" class="logo" style="color:#fff">
                <x-logo />
            </a>

            <div>
                <h2>Una cuenta, toda una ciudad conectada.</h2>
                <p>Al registrarte podrás crear reportes con fotografía y ubicación, y consultar el historial completo de cada caso.</p>
                <ul class="auth__lista">
                    <li>Registro gratuito en menos de un minuto.</li>
                    <li>Historial personal de todos tus reportes.</li>
                    <li>Seguimiento con códigos únicos y estados claros.</li>
                    <li>Mapa interactivo de incidencias de la ciudad.</li>
                </ul>
            </div>

            <p class="pequeno" style="color:#8fb5a6;margin:0">
                Loja Conecta · Reportes ciudadanos para una ciudad más habitable.
            </p>
        </aside>
    </div>
@endsection
