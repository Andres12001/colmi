@extends('layouts.auth')
@section('title', 'Restablecer Contraseña')

@section('content')
<div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8" x-data="{ showPass: false, showConf: false }">
    <div class="mb-6">
        <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-lock-open text-primary-600 text-xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Nueva contraseña</h2>
        <p class="text-gray-500 text-sm mt-1">Ingresa tu nueva contraseña para restablecer el acceso a tu cuenta.</p>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required readonly
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl outline-none transition bg-gray-100 text-sm text-gray-600">
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Nueva contraseña</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                </div>
                <input :type="showPass ? 'text' : 'password'" id="password" name="password" required autofocus
                       placeholder="Mínimo 8 caracteres"
                       class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'" style="font-size: 13px"></i>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirmar nueva contraseña</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-shield-alt text-gray-400 text-sm"></i>
                </div>
                <input :type="showConf ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required
                       placeholder="Repite la contraseña"
                       class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                <button type="button" @click="showConf = !showConf" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <i class="fas" :class="showConf ? 'fa-eye-slash' : 'fa-eye'" style="font-size: 13px"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
            <i class="fas fa-save mr-2"></i> Restablecer contraseña
        </button>
    </form>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
