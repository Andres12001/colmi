<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckDownloadLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $plan = $user->currentPlan();

        if ($plan && $user->todayDownloads() >= $plan->max_downloads_per_day) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Has alcanzado el límite de descargas diarias. Actualiza tu plan para más descargas.'], 403);
            }
            return back()->with('error', 'Has alcanzado el límite de descargas diarias. Actualiza tu plan para más descargas.');
        }

        return $next($request);
    }
}
