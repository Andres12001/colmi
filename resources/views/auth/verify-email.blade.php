@extends('layouts.auth')
@section('title', 'Verificar Email')

@section('content')
<div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8">
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-envelope-open-text text-primary-600 text-2xl"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-gray-900">Verifica tu correo</h2>
        <p class="text-gray-500 text-sm mt-2 leading-relaxed">
            Te hemos enviado un enlace de verificación a tu correo electrónico.
            Revisa tu bandeja de entrada y haz clic en el enlace para activar tu cuenta.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-6">
        <div class="flex items-start gap-3">
            <i class="fas fa-info-circle text-amber-500 mt-0.5"></i>
            <div class="text-sm text-amber-700">
                <p class="font-semibold mb-1">¿No encuentras el correo?</p>
                <ul class="space-y-1 text-xs">
                    <li>• Revisa tu carpeta de <strong>spam</strong> o correo no deseado</li>
                    <li>• Asegúrate de que el correo registrado sea correcto</li>
                    <li>• El enlace expira en 60 minutos</li>
                </ul>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
            <i class="fas fa-paper-plane mr-2"></i> Reenviar enlace de verificación
        </button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center text-xs"><span class="bg-white px-4 text-gray-400">o</span></div>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-gray-500 hover:text-gray-700 text-sm font-medium transition">
            <i class="fas fa-sign-out-alt mr-1"></i> Cerrar sesión e intentar con otro correo
        </button>
    </form>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
