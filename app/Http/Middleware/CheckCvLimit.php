<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Cv;
use App\Models\Plan;

class CheckCvLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $plan = $user->currentPlan();

        if (!$plan) {
            $plan = Plan::where('slug', 'gratuito')->first();
        }

        if (!$plan) {
            return $next($request);
        }

        $activeCvs = $user->cvs()->count();

        // Count CVs deleted in the last 24 hours to prevent delete-and-recreate loophole
        $recentlyDeletedCvs = Cv::withTrashed()
            ->where('user_id', $user->id)
            ->whereNotNull('deleted_at')
            ->where('deleted_at', '>=', now()->subHours(24))
            ->count();

        $totalCvSlots = $activeCvs + $recentlyDeletedCvs;

        if ($totalCvSlots >= $plan->max_cvs) {
            $message = $recentlyDeletedCvs > 0
                ? 'Has alcanzado el límite de CVs de tu plan. Has eliminado un CV recientemente, debes esperar 24 horas para crear otro.'
                : 'Has alcanzado el límite de CVs de tu plan. Actualiza tu plan para crear más.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            return redirect()->route('plans.index')->with('error', $message);
        }

        return $next($request);
    }
}
