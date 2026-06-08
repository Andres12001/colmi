@extends('layouts.app')
@section('title', 'Mi Perfil')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900">Mi Perfil</h1>
        <p class="text-gray-500 mt-1">Consulta tu información personal y gestiona tu cuenta</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left column: user info + plan -->
        <div class="lg:col-span-1 space-y-5">

            <!-- Avatar + info card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl flex items-center justify-center text-white text-2xl font-extrabold shadow-lg shadow-primary-200/50 mx-auto">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <h2 class="mt-4 text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $user->email }}</p>
                @if($user->country)
                <p class="text-xs text-gray-400 mt-1"><i class="fas fa-map-marker-alt mr-1"></i>{{ $user->country }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-1"><i class="fas fa-calendar-alt mr-1"></i>Miembro desde {{ $user->created_at->format('M Y') }}</p>
            </div>

            <!-- Plan card -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Plan actual</h3>

                @php
                    $planSlug = $plan?->slug ?? 'gratuito';
                    $isPremium = in_array($planSlug, ['premium', 'ilimitado']);
                @endphp

                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center
                        {{ $isPremium ? 'bg-gradient-to-br from-yellow-400 to-orange-500 shadow-lg shadow-yellow-200/50' : 'bg-gradient-to-br from-gray-300 to-gray-400' }}">
                        <i class="fas {{ $isPremium ? 'fa-crown' : 'fa-user' }} text-white text-sm"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $plan?->name ?? 'Gratuito' }}</p>
                        @if($isPremium)
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200">Premium</span>
                        @else
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Gratuito</span>
                        @endif
                    </div>
                </div>

                @if($isPremium && $timeRemaining !== null)
                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-3 border border-yellow-100 mb-3">
                    <p class="text-xs text-yellow-700 font-medium mb-2"><i class="fas fa-clock mr-1"></i>Tiempo restante</p>
                    <div class="flex items-end gap-3">
                        <div class="text-center">
                            <p class="text-2xl font-extrabold text-yellow-800 leading-none">{{ $timeRemaining['days'] }}</p>
                            <p class="text-xs text-yellow-600 mt-0.5">días</p>
                        </div>
                        <span class="text-yellow-400 font-bold text-lg leading-none mb-3">:</span>
                        <div class="text-center">
                            <p class="text-2xl font-extrabold text-yellow-800 leading-none">{{ str_pad($timeRemaining['hours'], 2, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-yellow-600 mt-0.5">horas</p>
                        </div>
                        <span class="text-yellow-400 font-bold text-lg leading-none mb-3">:</span>
                        <div class="text-center">
                            <p class="text-2xl font-extrabold text-yellow-800 leading-none">{{ str_pad($timeRemaining['minutes'], 2, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-yellow-600 mt-0.5">min</p>
                        </div>
                    </div>
                    @if($subscription?->ends_at)
                    <p class="text-xs text-yellow-600 mt-2">Vence el {{ $subscription->ends_at->format('d/m/Y') }}</p>
                    @endif
                    @if($timeRemaining['days'] <= 7)
                    <div class="mt-2">
                        <div class="h-1.5 bg-yellow-200 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full" style="width: {{ min(100, ($timeRemaining['days'] / 30) * 100) }}%"></div>
                        </div>
                        <p class="text-xs text-orange-600 mt-1 font-medium"><i class="fas fa-exclamation-circle mr-1"></i>Tu plan vence pronto</p>
                    </div>
                    @endif
                </div>
                @endif

                @if(!$isPremium)
                <a href="{{ route('plans.index') }}" class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-primary-600 to-primary-700 text-white py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition shadow-lg shadow-primary-200/50 mt-2">
                    <i class="fas fa-arrow-up"></i> Mejorar plan
                </a>
                @endif
            </div>

        </div>

        <!-- Right column: change password + tickets + delete account -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Mis tickets -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200/50">
                            <i class="fas fa-ticket text-white text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Soporte / Tickets</h3>
                            <p class="text-sm text-gray-500">Envía una duda o reporte un problema</p>
                        </div>
                    </div>
                    <a href="{{ route('tickets.index') }}"
                       class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 transition shadow-sm">
                        <i class="fas fa-list-ul text-xs"></i> Mis tickets
                    </a>
                </div>
                <a href="{{ route('tickets.create') }}"
                   class="flex items-center justify-center gap-2 w-full border-2 border-dashed border-blue-200 text-blue-600 hover:bg-blue-50 transition rounded-xl py-3 text-sm font-semibold">
                    <i class="fas fa-plus"></i> Abrir nuevo ticket
                </a>
            </div>

            <!-- Change password -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg shadow-primary-200/50">
                        <i class="fas fa-lock text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Cambiar contraseña</h3>
                        <p class="text-sm text-gray-500">Asegúrate de usar una contraseña segura</p>
                    </div>
                </div>

                @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                    <ul class="text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                        <li class="flex items-start gap-2"><i class="fas fa-circle-exclamation mt-0.5 flex-shrink-0"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('profile.changePassword') }}" x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
                    @csrf

                    <!-- Current password -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Contraseña actual</label>
                        <div class="relative">
                            <input :type="showCurrent ? 'text' : 'password'"
                                   name="current_password"
                                   class="w-full px-4 py-3 pr-11 rounded-xl border {{ $errors->has('current_password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }} text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition"
                                   placeholder="Tu contraseña actual">
                            <button type="button" @click="showCurrent = !showCurrent" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <i class="fas" :class="showCurrent ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('current_password')
                        <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New password -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nueva contraseña</label>
                        <div class="relative">
                            <input :type="showNew ? 'text' : 'password'"
                                   name="password"
                                   class="w-full px-4 py-3 pr-11 rounded-xl border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }} text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition"
                                   placeholder="Mínimo 8 caracteres">
                            <button type="button" @click="showNew = !showNew" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <i class="fas" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm password -->
                    <div class="mb-7">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirmar nueva contraseña</label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'"
                                   name="password_confirmation"
                                   class="w-full px-4 py-3 pr-11 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition"
                                   placeholder="Repite la nueva contraseña">
                            <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <i class="fas" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition shadow-lg shadow-primary-200/50 text-sm">
                        <i class="fas fa-shield-halved"></i> Actualizar contraseña
                    </button>
                </form>
            </div>

            <!-- Delete account -->
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-6 sm:p-8"
                 x-data="{ open: {{ $errors->has('confirm_password') ? 'true' : 'false' }} }">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-200/50">
                        <i class="fas fa-trash text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Eliminar cuenta</h3>
                        <p class="text-sm text-gray-500">Esta acción es irreversible</p>
                    </div>
                </div>

                <p class="text-sm text-gray-500 mb-4">
                    Al eliminar tu cuenta se borrarán permanentemente todos tus CVs, análisis, descargas y datos asociados.
                </p>

                <button @click="open = true"
                        class="flex items-center gap-2 text-sm font-semibold text-red-600 border border-red-200 hover:bg-red-50 px-5 py-2.5 rounded-xl transition">
                    <i class="fas fa-trash-alt"></i> Eliminar mi cuenta
                </button>

                <!-- Confirmation modal -->
                <div x-show="open" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6"
                         @click.outside="open = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">¿Eliminar cuenta?</h4>
                                <p class="text-xs text-gray-500">Esta acción no se puede deshacer</p>
                            </div>
                        </div>

                        @if($errors->has('confirm_password'))
                        <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-600">
                            <i class="fas fa-circle-exclamation mr-1"></i>{{ $errors->first('confirm_password') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('profile.deleteAccount') }}"
                              x-data="{ showPwd: false }">
                            @csrf
                            @method('DELETE')
                            <div class="mb-5">
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirma tu contraseña</label>
                                <div class="relative">
                                    <input :type="showPwd ? 'text' : 'password'"
                                           name="confirm_password"
                                           class="w-full px-4 py-3 pr-11 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent transition"
                                           placeholder="Tu contraseña actual">
                                    <button type="button" @click="showPwd = !showPwd" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                        <i class="fas" :class="showPwd ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" @click="open = false"
                                        class="flex-1 border border-gray-200 text-gray-600 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                                    Cancelar
                                </button>
                                <button type="submit"
                                        class="flex-1 bg-gradient-to-r from-red-600 to-rose-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition shadow-lg shadow-red-200/50">
                                    <i class="fas fa-trash-alt mr-1"></i> Sí, eliminar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection
