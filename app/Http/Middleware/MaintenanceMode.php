<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!SiteSetting::isMaintenanceMode()) {
            return $next($request);
        }

        // Admins siempre pasan
        if ($request->user() && $request->user()->isAdmin()) {
            return $next($request);
        }

        // Verificar cookie de acceso por contraseña
        if ($request->cookie('maintenance_bypass')) {
            $storedTokenHash = SiteSetting::get('maintenance_bypass_token');
            $cookieTokenHash = hash('sha256', $request->cookie('maintenance_bypass'));
            if ($storedTokenHash && hash_equals($storedTokenHash, $cookieTokenHash)) {
                return $next($request);
            }
        }

        // Permitir acceso a la ruta de login de mantenimiento y rutas admin
        if ($request->is('maintenance-access') || $request->is('admin/*') || $request->is('login') || $request->is('logout')) {
            return $next($request);
        }

        return response()->view('maintenance', [
            'message' => SiteSetting::get('maintenance_message', 'Estamos realizando mejoras. Volveremos pronto.'),
        ], 503);
    }
}
