@extends('layouts.admin')
@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')
@section('page-description', 'Administra los usuarios registrados en la plataforma')

@section('content')
<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-users text-blue-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $totalUsers }}</p>
            <p class="text-xs text-gray-500">Total</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-user-plus text-green-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $usersToday }}</p>
            <p class="text-xs text-gray-500">Hoy</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-crown text-purple-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $premiumUsers }}</p>
            <p class="text-xs text-gray-500">Premium</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-user-shield text-red-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $adminCount }}</p>
            <p class="text-xs text-gray-500">Admins</p>
        </div>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-xl border border-gray-200 mb-6">
    <div class="px-5 py-4 border-b border-gray-100">
        <form method="GET" action="{{ route('admin.users') }}" class="flex gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o email..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
            </div>
            <select name="role" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-primary-500 focus:border-primary-500">
                <option value="">Todos los roles</option>
                <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>Usuarios</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admins</option>
            </select>
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                Filtrar
            </button>
            @if(request('search') || request('role'))
                <a href="{{ route('admin.users') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    Limpiar
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3 font-semibold">Usuario</th>
                    <th class="px-5 py-3 font-semibold">País</th>
                    <th class="px-5 py-3 font-semibold">Plan</th>
                    <th class="px-5 py-3 font-semibold">CVs</th>
                    <th class="px-5 py-3 font-semibold">Descargas</th>
                    <th class="px-5 py-3 font-semibold">Rol</th>
                    <th class="px-5 py-3 font-semibold">Registro</th>
                    <th class="px-5 py-3 font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0
                                    {{ $user->role === 'admin' ? 'bg-gradient-to-br from-red-500 to-rose-600' : 'bg-gradient-to-br from-primary-500 to-blue-600' }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $user->country ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @if($user->activeSubscription)
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                    <i class="fas fa-crown text-amber-500 text-[10px]"></i>
                                    {{ $user->activeSubscription->plan->name }}
                                </span>
                            @else
                                <span class="text-xs text-gray-400">Gratuito</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium text-gray-700">{{ $user->cvs_count }}</td>
                        <td class="px-5 py-3 font-medium text-gray-700">{{ $user->downloads_count }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-3">
                            @if($user->id !== auth()->id())
                            <div class="flex items-center gap-2" x-data="{ open: false }">
                                <form method="POST" action="{{ route('admin.users.toggleRole', $user) }}" class="inline"
                                      onsubmit="return confirm('¿Cambiar rol de {{ $user->name }}?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                                        {{ $user->role === 'admin' ? 'Hacer Usuario' : 'Hacer Admin' }}
                                    </button>
                                </form>

                                <!-- Dropdown de más acciones -->
                                <div class="relative">
                                    <button @click="open = !open" @click.outside="open = false"
                                            class="text-gray-400 hover:text-gray-600 p-1 rounded transition" title="Más acciones">
                                        <i class="fas fa-ellipsis-v text-xs"></i>
                                    </button>
                                    <div x-show="open" x-cloak
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         class="absolute right-0 z-20 mt-1 w-52 bg-white rounded-xl shadow-lg border border-gray-100 py-1">

                                        <!-- Reset descargas de hoy -->
                                        <form method="POST" action="{{ route('admin.users.resetDownloads', $user) }}"
                                              onsubmit="return confirm('¿Restablecer las descargas de hoy de {{ addslashes($user->name) }}?\n\nEsto eliminará sus {{ $user->todayDownloads() }} descarga(s) registradas hoy y podrá volver a descargar.')">
                                            @csrf
                                            <button type="submit"
                                                    class="flex items-center gap-2.5 w-full px-4 py-2.5 text-xs text-left text-orange-600 hover:bg-orange-50 transition">
                                                <i class="fas fa-rotate-left w-4 text-center"></i>
                                                <div>
                                                    <p class="font-semibold">Restablecer descargas</p>
                                                    <p class="text-orange-400">{{ $user->todayDownloads() }} descarga(s) hoy</p>
                                                </div>
                                            </button>
                                        </form>

                                        <div class="border-t border-gray-100 my-1"></div>

                                        <!-- Eliminar usuario -->
                                        <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                                              onsubmit="return confirm('¿Eliminar a {{ addslashes($user->name) }} ({{ $user->email }})?\n\nEsta acción no se puede deshacer.')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                    class="flex items-center gap-2.5 w-full px-4 py-2.5 text-xs text-left text-red-600 hover:bg-red-50 transition">
                                                <i class="fas fa-trash-alt w-4 text-center"></i>
                                                <span class="font-semibold">Eliminar usuario</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                                <span class="text-xs text-gray-400">Tú</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                            <i class="fas fa-users text-3xl mb-2"></i>
                            <p>No se encontraron usuarios.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="border-t border-gray-100 px-5 py-4">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
