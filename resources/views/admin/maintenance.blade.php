@extends('layouts.admin')
@section('title', 'Modo Mantenimiento')
@section('page-title', 'Modo Mantenimiento')
@section('page-description', 'Activa o desactiva el modo mantenimiento del sitio')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Toggle Maintenance -->
    <div class="bg-white rounded-xl border border-gray-200 lg:col-span-2">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">
                <i class="fas fa-power-off text-gray-400 mr-2"></i>Estado del Modo Mantenimiento
            </h3>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full {{ $isActive ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                <span class="w-2 h-2 rounded-full {{ $isActive ? 'bg-red-500' : 'bg-green-500' }}"></span>
                {{ $isActive ? 'ACTIVADO' : 'DESACTIVADO' }}
            </span>
        </div>
        <div class="p-5">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    @if($isActive)
                        <p class="text-sm text-gray-700 font-semibold">El sitio está en modo mantenimiento</p>
                        <p class="text-xs text-gray-400 mt-1">Los visitantes verán la página de mantenimiento. Los administradores y usuarios con contraseña pueden acceder normalmente.</p>
                    @else
                        <p class="text-sm text-gray-700 font-semibold">El sitio está funcionando normalmente</p>
                        <p class="text-xs text-gray-400 mt-1">Todos los usuarios pueden acceder al sitio sin restricciones.</p>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.maintenance.toggle') }}">
                    @csrf
                    @if($isActive)
                        <button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-green-700 transition flex items-center gap-2 whitespace-nowrap">
                            <i class="fas fa-toggle-on"></i> Desactivar Mantenimiento
                        </button>
                    @else
                        <button type="submit" class="bg-red-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-red-700 transition flex items-center gap-2 whitespace-nowrap"
                                onclick="return confirm('¿Estás seguro de activar el modo mantenimiento? Los usuarios no podrán acceder al sitio.')">
                            <i class="fas fa-toggle-off"></i> Activar Mantenimiento
                        </button>
                    @endif
                </form>
            </div>

            @if($isActive)
                <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                    <p class="text-xs text-amber-700"><i class="fas fa-info-circle mr-1"></i> <strong>Nota:</strong> Los administradores logueados siempre tienen acceso. Los usuarios autorizados pueden ingresar con la contraseña de mantenimiento en <a href="{{ route('maintenance.access') }}" target="_blank" class="underline font-semibold">/maintenance-access</a></p>
                </div>
            @endif
        </div>
    </div>

    <!-- Update Message -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-comment-alt text-gray-400 mr-2"></i>Mensaje de Mantenimiento</h3>
        </div>
        <div class="p-5">
            <form method="POST" action="{{ route('admin.maintenance.message') }}">
                @csrf
                <div class="mb-4">
                    <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Mensaje visible para los visitantes</label>
                    <textarea id="message" name="message" rows="4"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition resize-none"
                        placeholder="Escribe el mensaje que verán los visitantes..."
                        required maxlength="500">{{ old('message', $message) }}</textarea>
                    @error('message')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400 mt-1">Máximo 500 caracteres.</p>
                </div>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition w-full">
                    <i class="fas fa-save mr-1"></i> Guardar Mensaje
                </button>
            </form>
        </div>
    </div>

    <!-- Update Password -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-key text-gray-400 mr-2"></i>Contraseña de Acceso</h3>
        </div>
        <div class="p-5">
            <form method="POST" action="{{ route('admin.maintenance.password') }}">
                @csrf
                <div class="mb-3">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Nueva contraseña</label>
                    <input type="password" id="password" name="password"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        placeholder="Mínimo 4 caracteres" required minlength="4">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmar contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                        placeholder="Repite la contraseña" required minlength="4">
                </div>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-800 transition w-full">
                    <i class="fas fa-key mr-1"></i> Cambiar Contraseña
                </button>
            </form>
            <p class="text-xs text-gray-400 mt-3"><i class="fas fa-info-circle mr-1"></i>Esta contraseña permite a personal autorizado acceder al sitio durante el mantenimiento.</p>
        </div>
    </div>

    <!-- Preview -->
    <div class="bg-white rounded-xl border border-gray-200 lg:col-span-2">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-bold text-gray-900"><i class="fas fa-eye text-gray-400 mr-2"></i>Vista Previa</h3>
        </div>
        <div class="p-5">
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-6 text-center">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-alt text-white text-xs"></i>
                    </div>
                    <span class="text-lg font-extrabold text-gray-900">Colmi<span class="text-blue-600">CV</span></span>
                </div>
                <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-xs font-semibold border border-blue-100 mb-4">
                    <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
                    Mantenimiento programado
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-blue-50 to-purple-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-cogs text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Estamos mejorando tu experiencia</h3>
                <p class="text-sm text-gray-500 max-w-sm mx-auto">{{ $message }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
