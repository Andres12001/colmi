@extends('layouts.auth')
@section('title', 'Iniciar Sesión')

@section('content')
<div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">Bienvenido de vuelta</h2>
        <p class="text-gray-500 text-sm mt-1">Inicia sesión para continuar creando tu CV</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                </div>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="tu@email.com"
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Contraseña</label>
            <div class="relative" x-data="{ show: false }">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                </div>
                <input :type="show ? 'text' : 'password'" id="password" name="password" required
                       placeholder="••••••••"
                       class="w-full pl-10 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                    <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                <span class="text-sm text-gray-600">Recordarme</span>
            </label>
            <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
            <i class="fas fa-sign-in-alt mr-2"></i> Iniciar Sesión
        </button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center text-xs"><span class="bg-white px-4 text-gray-400">o</span></div>
    </div>

    <p class="text-center text-sm text-gray-500">
        ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Regístrate gratis</a>
    </p>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
