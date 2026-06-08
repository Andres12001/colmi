<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cv;
use App\Models\CvAnalysis;
use App\Models\Download;
use App\Models\Plan;
use App\Models\PlanMpPrice;
use App\Models\Subscription;
use App\Models\Template;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_cvs' => Cv::count(),
            'total_analyses' => CvAnalysis::count(),
            'total_downloads' => Download::count(),
            'downloads_today' => Download::whereDate('downloaded_at', today())->count(),
            'premium_percentage' => $this->getPremiumPercentage(),
            'recent_users' => User::latest()->take(8)->get(),
            'cvs_today' => Cv::whereDate('created_at', today())->count(),
            'users_today' => User::whereDate('created_at', today())->count(),
        ];

        $plans = Plan::withCount(['subscriptions' => fn($q) => $q->where('status', 'active')])->get();
        $popularTemplates = Template::withCount('cvs')->orderByDesc('cvs_count')->take(7)->get();
        $revenueStats = $this->getRevenueStats();
        $growthStats = $this->getGrowthStats();

        return view('admin.dashboard', compact('stats', 'plans', 'popularTemplates', 'revenueStats', 'growthStats'));
    }

    public function plans()
    {
        $plans = Plan::withCount(['subscriptions' => fn($q) => $q->where('status', 'active')])->with('mpPrice')->get();
        return view('admin.plans', compact('plans'));
    }

    public function updatePlan(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'price'                 => 'required|numeric|min:0',
            'max_cvs'               => 'required|integer|min:1',
            'max_downloads_per_day' => 'required|integer|min:1',
            'is_active'             => 'boolean',
            'mp_price'              => 'nullable|numeric|min:0',
        ]);

        $plan->update([
            'name'                  => $validated['name'],
            'price'                 => $validated['price'],
            'max_cvs'               => $validated['max_cvs'],
            'max_downloads_per_day' => $validated['max_downloads_per_day'],
            'is_active'             => $validated['is_active'] ?? false,
        ]);

        if ($plan->slug !== 'gratuito') {
            if (!empty($validated['mp_price'])) {
                PlanMpPrice::updateOrCreate(
                    ['plan_id' => $plan->id],
                    ['price' => $validated['mp_price'], 'currency' => 'CLP']
                );
            } else {
                PlanMpPrice::where('plan_id', $plan->id)->delete();
            }
        }

        return redirect()->route('admin.plans')->with('success', 'Plan actualizado exitosamente.');
    }

    public function users(Request $request)
    {
        $query = User::with('activeSubscription.plan')->withCount(['cvs', 'downloads']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->latest()->paginate(20);

        $totalUsers = User::count();
        $usersToday = User::whereDate('created_at', today())->count();
        $premiumUsers = User::whereHas('subscriptions', fn($q) => $q->where('status', 'active'))->count();
        $adminCount = User::where('role', 'admin')->count();

        return view('admin.users', compact('users', 'totalUsers', 'usersToday', 'premiumUsers', 'adminCount'));
    }

    public function toggleUserRole(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'No puedes cambiar tu propio rol.');
        }

        $newRole = $user->role === 'admin' ? 'user' : 'admin';

        // Prevent removing the last admin
        if ($user->role === 'admin' && $newRole === 'user') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return redirect()->route('admin.users')->with('error', 'No puedes eliminar el último administrador.');
            }
        }

        $user->update(['role' => $newRole]);

        return redirect()->route('admin.users')->with('success', "Rol de {$user->name} actualizado a " . ucfirst($newRole) . ".");
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // Prevent deleting the last admin
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return redirect()->route('admin.users')->with('error', 'No puedes eliminar el último administrador.');
            }
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users')->with('success', "Usuario {$name} eliminado exitosamente.");
    }

    public function resetUserDownloads(User $user)
    {
        $deleted = $user->downloads()->whereDate('downloaded_at', today())->delete();

        return redirect()->route('admin.users')->with('success',
            "Descargas de hoy de {$user->name} restablecidas ({$deleted} registros eliminados)."
        );
    }

    public function cvs(Request $request)
    {
        $query = Cv::with(['user', 'template']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $cvs = $query->latest()->paginate(15);

        $totalCvs = Cv::count();
        $cvsToday = Cv::whereDate('created_at', today())->count();
        $completedCvs = Cv::where('status', 'completed')->count();
        $draftCvs = Cv::where('status', 'draft')->count();
        $popularTemplates = Template::withCount('cvs')->orderByDesc('cvs_count')->take(7)->get();

        return view('admin.cvs', compact('cvs', 'totalCvs', 'cvsToday', 'completedCvs', 'draftCvs', 'popularTemplates'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        return redirect()->route('admin.settings')->with('success', 'Caché limpiada exitosamente.');
    }

    protected function getPremiumPercentage(): float
    {
        $total = User::count();
        if ($total === 0) return 0;

        $premium = User::whereHas('subscriptions', function ($query) {
            $query->where('status', 'active');
        })->count();

        return round(($premium / $total) * 100, 1);
    }

    protected function getRevenueStats(): array
    {
        $subsThisMonth = Subscription::whereNotNull('starts_at')
            ->whereMonth('starts_at', now()->month)
            ->whereYear('starts_at', now()->year)
            ->whereIn('status', ['active', 'cancelled', 'expired'])
            ->with('plan')
            ->get();

        $subsLastMonth = Subscription::whereNotNull('starts_at')
            ->whereMonth('starts_at', now()->subMonth()->month)
            ->whereYear('starts_at', now()->subMonth()->year)
            ->whereIn('status', ['active', 'cancelled', 'expired'])
            ->with('plan')
            ->get();

        $paypalSubs  = $subsThisMonth->filter(fn($s) => !empty($s->paypal_order_id));
        $mpSubs      = $subsThisMonth->filter(fn($s) => !empty($s->mp_payment_id));

        $grossThisMonth = $subsThisMonth->sum(fn($s) => $s->plan?->price ?? 0);
        $grossLastMonth = $subsLastMonth->sum(fn($s) => $s->plan?->price ?? 0);

        $paypalRevenue = $paypalSubs->sum(fn($s) => $s->plan?->price ?? 0);
        $mpRevenue     = $mpSubs->sum(fn($s) => $s->plan?->price ?? 0);

        // PayPal: 3.49% + $0.49 per transaction
        $paypalNet = $paypalRevenue - ($paypalRevenue * 0.0349) - ($paypalSubs->count() * 0.49);
        // MercadoPago: ~3.99%
        $mpNet = $mpRevenue * (1 - 0.0399);

        $netThisMonth = round(max(0, $paypalNet) + max(0, $mpNet), 2);

        $cancelledThisMonth = Subscription::where('status', 'cancelled')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->count();

        return [
            'gross_this_month'      => round($grossThisMonth, 2),
            'gross_last_month'      => round($grossLastMonth, 2),
            'net_this_month'        => $netThisMonth,
            'paypal_count'          => $paypalSubs->count(),
            'paypal_revenue'        => round($paypalRevenue, 2),
            'mp_count'              => $mpSubs->count(),
            'mp_revenue'            => round($mpRevenue, 2),
            'total_subs_this_month' => $subsThisMonth->count(),
            'cancelled_this_month'  => $cancelledThisMonth,
        ];
    }

    protected function getGrowthStats(): array
    {
        $usersLast7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'  => $date->format('d/m'),
                'count' => User::whereDate('created_at', $date)->count(),
            ];
        });

        $maxDay = max(1, $usersLast7Days->max('count'));

        return [
            'users_this_week'    => User::whereBetween('created_at', [now()->startOfWeek(), now()])->count(),
            'users_this_month'   => User::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'users_last_7_days'  => $usersLast7Days,
            'max_day'            => $maxDay,
        ];
    }
}
