@extends('layouts.admin')
@section('title', 'Currículums')
@section('page-title', 'Gestión de CVs')
@section('page-description', 'Vista general de todos los CVs creados en la plataforma')

@section('content')
<!-- Stats -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-file-alt text-green-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $totalCvs }}</p>
            <p class="text-xs text-gray-500">Total CVs</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-plus-circle text-blue-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $cvsToday }}</p>
            <p class="text-xs text-gray-500">Creados hoy</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-check-circle text-emerald-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $completedCvs }}</p>
            <p class="text-xs text-gray-500">Completados</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-edit text-amber-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $draftCvs }}</p>
            <p class="text-xs text-gray-500">Borradores</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    <!-- Popular Templates -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Plantillas Más Populares</h3>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($popularTemplates as $template)
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: {{ $template->color_primary }}15;">
                        <i class="fas fa-palette text-sm" style="color: {{ $template->color_primary }};"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $template->name }}</p>
                        <p class="text-xs text-gray-400">{{ $template->is_premium ? 'Premium' : 'Gratis' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-gray-900">{{ $template->cvs_count }}</span>
                        <span class="text-xs text-gray-400 block">CVs</span>
                    </div>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-gray-400">Sin datos.</p>
            @endforelse
        </div>
    </div>

    <!-- CVs Table -->
    <div class="xl:col-span-2 bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Últimos CVs Creados</h3>
            <span class="text-xs text-gray-400">{{ $totalCvs }} total</span>
        </div>

        <!-- Search -->
        <div class="px-5 py-3 border-b border-gray-50">
            <form method="GET" action="{{ route('admin.cvs') }}" class="flex gap-2">
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por título o usuario..."
                           class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
                </div>
                <select name="status" class="border border-gray-300 rounded-lg text-sm px-3 py-2">
                    <option value="">Estado</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Borrador</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completado</option>
                </select>
                <button type="submit" class="bg-gray-900 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition">
                    <i class="fas fa-filter"></i>
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3 font-semibold">CV</th>
                        <th class="px-5 py-3 font-semibold">Usuario</th>
                        <th class="px-5 py-3 font-semibold">Plantilla</th>
                        <th class="px-5 py-3 font-semibold">Estado</th>
                        <th class="px-5 py-3 font-semibold">Creado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($cvs as $cv)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3">
                                <p class="font-semibold text-gray-900">{{ $cv->title }}</p>
                                <p class="text-xs text-gray-400">ID: {{ $cv->id }}</p>
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded bg-primary-500 text-white text-xs flex items-center justify-center font-bold">
                                        {{ strtoupper(substr($cv->user->name, 0, 1)) }}
                                    </div>
                                    <span class="text-gray-700 text-sm">{{ $cv->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $cv->template->name ?? '—' }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $cv->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $cv->status === 'completed' ? 'Completado' : 'Borrador' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-xs text-gray-500">{{ $cv->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                                <i class="fas fa-file-alt text-3xl mb-2"></i>
                                <p>No se encontraron CVs.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cvs->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $cvs->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
