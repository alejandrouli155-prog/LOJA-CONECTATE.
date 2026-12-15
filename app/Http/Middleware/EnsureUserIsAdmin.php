<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Permite el acceso únicamente a usuarios con rol de administrador.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->esAdmin()) {
            abort(403, 'Esta sección está reservada para el equipo administrador.');
        }

        return $next($request);
    }
}
