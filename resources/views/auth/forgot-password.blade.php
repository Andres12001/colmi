@extends('layouts.auth')
@section('title', 'Recuperar Contraseña')

@section('content')
<div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8">
    <div class="mb-6">
        <div class="w-14 h-14 bg-primary-50 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-key text-primary-600 text-xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">¿Olvidaste tu contraseña?</h2>
        <p class="text-gray-500 text-sm mt-1">Ingresa tu correo y te enviaremos un enlace para restablecerla.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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

        <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
            <i class="fas fa-paper-plane mr-2"></i> Enviar enlace de recuperación
        </button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center text-xs"><span class="bg-white px-4 text-gray-400">o</span></div>
    </div>

    <p class="text-center text-sm text-gray-500">
        ¿Recordaste tu contraseña? <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Inicia sesión</a>
    </p>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
