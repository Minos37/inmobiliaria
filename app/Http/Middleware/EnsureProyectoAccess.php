<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProyectoAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $proyecto = $request->route('proyecto');

        // El dueño accede a todo sin restricción
        if ($request->user()->hasRole('dueño')) {
            return $next($request);
        }

        // Verificar si el usuario está asignado a este proyecto
        if (!$request->user()->proyectos->contains('slug', $proyecto->slug)) {
            abort(403, 'No tienes acceso a este proyecto.');
        }

        return $next($request);
    }
}
