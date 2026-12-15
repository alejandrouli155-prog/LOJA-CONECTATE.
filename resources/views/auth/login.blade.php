@extends('layouts.app')

@section('titulo', 'Iniciar sesión · Loja Conecta')

@section('content')
    <div class="auth">
        <div class="auth__panel">
            <div class="auth__caja">
                <span class="eyebrow">Acceso ciudadano</span>
                <h1>Bienvenido de nuevo</h1>
                <p class="auth__intro">Ingresa con tu cuenta para crear reportes y revisar el avance de tus casos.</p>

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="campo {{ $errors->has('email') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="email">Correo electrónico</label>
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="tucorreo@ejemplo.com" autocomplete="email" required autofocus>
                        @error('email')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="campo {{ $errors->has('password') ? 'campo--error' : '' }}">
                        <label class="campo__label" for="password">Contraseña</label>
                        <input class="input" type="password" id="password" name="password"
                               placeholder="Tu contraseña" autocomplete="current-password" required>
                        @error('password')
                            <span class="error-campo">⚠ {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="fila entre mb-3">
                        <label class="checkbox">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <span>Mantener mi sesión abierta</span>
                        </label>
                    </div>

                    <button type="submit" class="boton boton--primario boton--bloque">Ingresar a mi cuenta</button>
                </form>

                <p class="auth__pie">
                    ¿Todavía no tienes cuenta? <a href="{{ route('registro') }}">Regístrate gratis</a>
                </p>

                <div class="demo-cuentas">
                    <strong>🔑 Cuentas de demostración para revisión</strong>
                    Administrador: <code>admin@lojaconecta.ec</code> · <code>Admin123!</code><br>
                    Ciudadano: <code>maria@lojaconecta.ec</code> · <code>Ciudadano123!</code>
                </div>
            </div>
        </div>

        <aside class="auth__lateral">
            <a href="{{ route('home') }}" class="logo" style="color:#fff">
                <x-logo />
            </a>

            <div>
                <h2>Tu voz hace la diferencia en Loja.</h2>
                <p>Cuando un vecino reporta, toda la ciudad gana. Cada caso registrado queda documentado, ubicado y con seguimiento.</p>
                <ul class="auth__lista">
                    <li>Reporta basura, luminarias, calles y espacios públicos.</li>
                    <li>Adjunta fotos y marca la ubicación exacta en el mapa.</li>
                    <li>Recibe un código único para seguir tu caso.</li>
                    <li>Consulta el estado en cualquier momento.</li>
                </ul>
            </div>

            <p class="pequeno" style="color:#8fb5a6;margin:0">
                “Una ciudad limpia no es la que más se barre, sino la que menos se ensucia.”
            </p>
        </aside>
    </div>
@endsection
