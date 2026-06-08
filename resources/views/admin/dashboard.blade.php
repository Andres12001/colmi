@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Resumen general de la plataforma')

@section('content')
<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-blue-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $stats['users_today'] > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                +{{ $stats['users_today'] }} hoy
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ number_format($stats['total_users']) }}</p>
        <p class="text-xs text-gray-500 mt-1">Usuarios registrados</p>
    </div>
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-file-alt text-green-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $stats['cvs_today'] > 0 ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                +{{ $stats['cvs_today'] }} hoy
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ number_format($stats['total_cvs']) }}</p>
        <p class="text-xs text-gray-500 mt-1">CVs creados</p>
    </div>
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-download text-purple-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                +{{ $stats['downloads_today'] }} hoy
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ number_format($stats['total_downloads']) }}</p>
        <p class="text-xs text-gray-500 mt-1">Descargas totales</p>
    </div>
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-crown text-amber-600"></i>
            </div>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ $stats['premium_percentage'] }}%</p>
        <p class="text-xs text-gray-500 mt-1">Usuarios Premium</p>
    </div>
</div>

<!-- Revenue Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-emerald-600"></i>
            </div>
            @php $revDiff = $revenueStats['gross_this_month'] - $revenueStats['gross_last_month']; @endphp
            <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $revDiff >= 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                {{ $revDiff >= 0 ? '+' : '' }}${{ number_format($revDiff, 2) }}
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">${{ number_format($revenueStats['gross_this_month'], 2) }}</p>
        <p class="text-xs text-gray-500 mt-1">Ingresos brutos (mes)</p>
        <p class="text-xs text-gray-400 mt-0.5">Mes anterior: ${{ number_format($revenueStats['gross_last_month'], 2) }}</p>
    </div>

    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-teal-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-hand-holding-usd text-teal-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-gray-100 text-gray-500">
                ~{{ $revenueStats['gross_this_month'] > 0 ? round(($revenueStats['net_this_month'] / $revenueStats['gross_this_month']) * 100, 1) : 100 }}% neto
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">${{ number_format($revenueStats['net_this_month'], 2) }}</p>
        <p class="text-xs text-gray-500 mt-1">Ingresos netos (mes)</p>
        <p class="text-xs text-gray-400 mt-0.5">Tras comisiones PayPal/MP</p>
    </div>

    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fab fa-paypal text-blue-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-50 text-blue-600">
                {{ $revenueStats['paypal_count'] }} pagos
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">${{ number_format($revenueStats['paypal_revenue'], 2) }}</p>
        <p class="text-xs text-gray-500 mt-1">PayPal este mes</p>
        <p class="text-xs text-gray-400 mt-0.5">Comisión: 3.49% + $0.49/tx</p>
    </div>

    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-sky-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-credit-card text-sky-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-sky-50 text-sky-600">
                {{ $revenueStats['mp_count'] }} pagos
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">${{ number_format($revenueStats['mp_revenue'], 2) }}</p>
        <p class="text-xs text-gray-500 mt-1">MercadoPago este mes</p>
        <p class="text-xs text-gray-400 mt-0.5">Comisión: ~3.99%</p>
    </div>
</div>

<!-- Growth + Subs Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-violet-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-user-clock text-violet-600"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-violet-50 text-violet-600">Esta semana</span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ $growthStats['users_this_week'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Nuevos usuarios</p>
        <p class="text-xs text-gray-400 mt-0.5">Mes: {{ $growthStats['users_this_month'] }} · Hoy: {{ $stats['users_today'] }}</p>
    </div>

    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 bg-orange-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-orange-500"></i>
            </div>
            <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-700">
                +{{ $revenueStats['total_subs_this_month'] }} este mes
            </span>
        </div>
        <p class="text-2xl font-extrabold text-gray-900">{{ $revenueStats['total_subs_this_month'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Nuevas suscripciones</p>
        <p class="text-xs text-gray-400 mt-0.5">Canceladas: {{ $revenueStats['cancelled_this_month'] }}</p>
    </div>

    <div class="stat-card bg-white rounded-xl border border-gray-200 p-5 xl:col-span-2">
        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Nuevos usuarios — últimos 7 días</p>
        <div class="flex items-end gap-2 h-14">
            @foreach($growthStats['users_last_7_days'] as $day)
                @php $height = $growthStats['max_day'] > 0 ? round(($day['count'] / $growthStats['max_day']) * 100) : 0; @endphp
                <div class="flex-1 flex flex-col items-center gap-1">
                    <span class="text-xs font-bold text-gray-700">{{ $day['count'] > 0 ? $day['count'] : '' }}</span>
                    <div class="w-full rounded-t" style="height: {{ max(4, $height) }}%; min-height: 4px; background: {{ $day['count'] > 0 ? '#6366f1' : '#e5e7eb' }};"></div>
                    <span class="text-[10px] text-gray-400">{{ $day['date'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
    <!-- Recent Users -->
    <div class="xl:col-span-2 bg-white rounded-xl border border-gray-200">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Usuarios Recientes</h3>
            <a href="{{ route('admin.users') }}" class="text-xs text-primary-600 hover:text-primary-700 font-semibold">Ver todos <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($stats['recent_users'] as $user)
                <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs
                        {{ $user->role === 'admin' ? 'bg-gradient-to-br from-red-500 to-rose-600' : 'bg-gradient-to-br from-primary-500 to-blue-600' }}">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $user->email }}</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                        <p class="text-xs {{ $user->role === 'admin' ? 'text-red-500' : 'text-gray-400' }}">{{ ucfirst($user->role) }}</p>
                    </div>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-gray-400">No hay usuarios todavía.</p>
            @endforelse
        </div>
    </div>

    <!-- Plan Distribution -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Distribución de Planes</h3>
            <a href="{{ route('admin.plans') }}" class="text-xs text-primary-600 hover:text-primary-700 font-semibold">Editar</a>
        </div>
        <div class="p-5 space-y-4">
            @foreach($plans as $plan)
                @php
                    $totalSubs = $plans->sum('subscriptions_count') ?: 1;
                    $percent = round(($plan->subscriptions_count / $totalSubs) * 100);
                    $colors = ['gratuito' => 'blue', 'premium' => 'purple', 'ilimitado' => 'amber'];
                    $color = $colors[$plan->slug] ?? 'gray';
                @endphp
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-sm font-semibold text-gray-700">{{ $plan->name }}</span>
                        <span class="text-xs text-gray-500">{{ $plan->subscriptions_count }} subs · ${{ $plan->price }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-{{ $color }}-500 h-2 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Límites por Plan</h4>
            <div class="space-y-2 text-sm">
                @foreach($plans as $plan)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600">{{ $plan->name }}</span>
                        <span class="text-gray-400">{{ $plan->max_cvs }} CVs · {{ $plan->max_downloads_per_day }} desc/día</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Templates & Activity -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Most Used Templates -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Plantillas Más Usadas</h3>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($popularTemplates as $template)
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center" style="background: {{ $template->color_primary }}15;">
                        <i class="fas fa-palette" style="color: {{ $template->color_primary }};"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">{{ $template->name }}</p>
                        <p class="text-xs text-gray-400">{{ $template->is_premium ? 'Premium' : 'Gratis' }}</p>
                    </div>
                    <span class="text-sm font-bold text-gray-900">{{ $template->cvs_count }}</span>
                    <span class="text-xs text-gray-400">CVs</span>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-gray-400">Sin datos todavía.</p>
            @endforelse
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Acciones Rápidas</h3>
        </div>
        <div class="p-5 grid grid-cols-2 gap-3">
            <a href="{{ route('admin.users') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-blue-50 hover:bg-blue-100 transition group">
                <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-user-plus text-white"></i>
                </div>
                <span class="text-xs font-semibold text-blue-700">Usuarios</span>
            </a>
            <a href="{{ route('admin.plans') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-purple-50 hover:bg-purple-100 transition group">
                <div class="w-10 h-10 bg-purple-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-tags text-white"></i>
                </div>
                <span class="text-xs font-semibold text-purple-700">Planes</span>
            </a>
            <a href="{{ route('admin.cvs') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-green-50 hover:bg-green-100 transition group">
                <div class="w-10 h-10 bg-green-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-file-alt text-white"></i>
                </div>
                <span class="text-xs font-semibold text-green-700">CVs</span>
            </a>
            <a href="{{ route('admin.settings') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition group">
                <div class="w-10 h-10 bg-gray-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="fas fa-cog text-white"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Ajustes</span>
            </a>
        </div>

        <!-- System Info -->
        <div class="border-t border-gray-100 px-5 py-4">
            <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Sistema</h4>
            <div class="space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500"><i class="fab fa-laravel text-red-500 mr-2"></i>Laravel</span>
                    <span class="text-gray-700 font-medium">{{ app()->version() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500"><i class="fab fa-php text-indigo-500 mr-2"></i>PHP</span>
                    <span class="text-gray-700 font-medium">{{ phpversion() }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500"><i class="fas fa-database text-blue-500 mr-2"></i>Análisis IA</span>
                    <span class="text-gray-700 font-medium">{{ $stats['total_analyses'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
