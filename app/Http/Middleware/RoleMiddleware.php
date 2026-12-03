<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Verifica que el usuario autenticado posea el rol autorizado para la ruta.
     * @param Request $request Solicitud HTTP entrante
     * @param Closure $next Siguiente capa del pipeline
     * @param string $rol Rol requerido ('artesano' o 'comprador')
     * @return Response Respuesta HTTP o bloqueo 403
     */
    public function handle(Request $request, Closure $next, string $rol): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (auth()->user()->rol !== $rol) {
            abort(403, 'Acceso denegado: Tu rol de usuario no tiene permisos para acceder a este módulo.');
        }

        return $next($request);
    }
}
