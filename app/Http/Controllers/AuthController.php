<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'barrio' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
            'terminos' => ['accepted'],
        ]);

        $usuario = User::query()->create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'barrio' => $datos['barrio'] ?? null,
            'password' => $datos['password'],
            'role' => 'ciudadano',
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()
            ->route('mis-reportes')
            ->with('exito', '¡Bienvenido/a a Loja Conecta! Tu cuenta fue creada correctamente.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credenciales, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'El correo o la contraseña no son correctos.']);
        }

        $request->session()->regenerate();

        $destino = $request->user()->esAdmin()
            ? route('admin.dashboard')
            : route('mis-reportes');

        return redirect()->intended($destino)
            ->with('exito', 'Sesión iniciada. ¡Gracias por cuidar Loja!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('exito', 'Tu sesión se cerró correctamente.');
    }
}
