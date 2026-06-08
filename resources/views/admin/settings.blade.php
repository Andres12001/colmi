@extends('layouts.admin')
@section('title', 'Configuración')
@section('page-title', 'Configuración')
@section('page-description', 'Información del sistema y configuración general')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- System Info -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-server text-gray-400 mr-2"></i>Información del Sistema</h3>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Laravel</span>
                <span class="text-sm font-semibold text-gray-900">{{ app()->version() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">PHP</span>
                <span class="text-sm font-semibold text-gray-900">{{ phpversion() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Entorno</span>
                <span class="text-sm font-semibold px-2 py-0.5 rounded-full {{ app()->environment('production') ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                    {{ app()->environment() }}
                </span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Debug Mode</span>
                <span class="text-sm font-semibold {{ config('app.debug') ? 'text-red-600' : 'text-green-600' }}">
                    {{ config('app.debug') ? 'Activado' : 'Desactivado' }}
                </span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Zona Horaria</span>
                <span class="text-sm font-semibold text-gray-900">{{ config('app.timezone') }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-500">Cache Driver</span>
                <span class="text-sm font-semibold text-gray-900">{{ config('cache.default') }}</span>
            </div>
        </div>
    </div>

    <!-- Database Stats -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-database text-gray-400 mr-2"></i>Estadísticas de Base de Datos</h3>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Usuarios</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\User::count() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">CVs</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\Cv::count() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Plantillas</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\Template::count() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Planes</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\Plan::count() }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Descargas</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\Download::count() }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-500">Análisis IA</span>
                <span class="text-sm font-semibold text-gray-900">{{ \App\Models\CvAnalysis::count() }}</span>
            </div>
        </div>
    </div>

    <!-- API Configuration -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-key text-gray-400 mr-2"></i>Configuración de IA</h3>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">API Key</span>
                <span class="text-sm font-semibold text-gray-900">
                    @if(config('services.deepseek.key'))
                        <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Configurada</span>
                    @else
                        <span class="text-red-600"><i class="fas fa-times-circle mr-1"></i>No configurada</span>
                    @endif
                </span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-50">
                <span class="text-sm text-gray-500">Modelo</span>
                <span class="text-sm font-semibold text-gray-900">{{ config('services.deepseek.model', 'deepseek-chat') }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-500">URL Base</span>
                <span class="text-sm font-semibold text-gray-900 truncate max-w-[200px]">{{ config('services.deepseek.url', '—') }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-tools text-gray-400 mr-2"></i>Mantenimiento</h3>
        </div>
        <div class="p-5 space-y-3">
            <form method="POST" action="{{ route('admin.cache.clear') }}" class="flex items-center justify-between">
                @csrf
                <div>
                    <p class="text-sm font-semibold text-gray-700">Limpiar Caché</p>
                    <p class="text-xs text-gray-400">Elimina toda la caché de la aplicación</p>
                </div>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition">
                    <i class="fas fa-broom mr-1"></i> Ejecutar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
