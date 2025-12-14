<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalAuthMiddleware
{
    /**
     * Middleware para validar autenticación del portal público
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si el ciudadano está autenticado en el portal
        if (!session()->has('portal_authenticated') || !session('portal_authenticated')) {
            // Si es una petición AJAX/API, retornar JSON
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión no válida. Por favor, inicia sesión nuevamente.'
                ], 401);
            }
            
            // Si es una petición web, redirigir al login
            return redirect()->route('portal.solicitudes.login')
                ->with('error', 'Por favor, inicia sesión para acceder al portal.');
        }

        // Validar que los datos de sesión sean válidos
        if (!session()->has('portal_ciudadano_id') || !session()->has('portal_miembro_id')) {
            session()->flush();
            
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesión corrupta. Por favor, inicia sesión nuevamente.'
                ], 401);
            }
            
            return redirect()->route('portal.solicitudes.login')
                ->with('error', 'Sesión inválida. Por favor, inicia sesión nuevamente.');
        }

        // Todo OK, continuar con la solicitud
        return $next($request);
    }
}
