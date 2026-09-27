<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdministradorMiddleware
{
    /**
     * Verifica que el usuario autenticado
     * tenga el rol de administrador.
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
         * Si no existe un usuario autenticado
         * o el usuario no es administrador,
         * se bloquea el acceso.
         */
        if (!$request->user() || !$request->user()->esAdministrador()) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        /*
         * Si el usuario es administrador,
         * permitimos que la petición continúe.
         */
        return $next($request);
    }
}