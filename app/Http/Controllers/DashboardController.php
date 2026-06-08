<?php

namespace App\Http\Controllers;

use App\Models\Cv;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $cvs = $user->cvs()->with('template')->latest()->get();
        $plan = $user->currentPlan();
        $downloadsToday = $user->todayDownloads();
        $analyses = $user->cvAnalyses()->latest()->take(5)->get();

        return view('dashboard', compact('cvs', 'plan', 'downloadsToday', 'analyses'));
    }
}
