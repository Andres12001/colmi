@extends('layouts.auth')
@section('title', 'Registro')

@section('content')
<div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8" x-data="{ showPass: false, showConf: false }">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">Crea tu cuenta</h2>
        <p class="text-gray-500 text-sm mt-1">Comienza a crear CVs profesionales gratis</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nombre completo</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none"><i class="fas fa-user text-gray-400 text-sm"></i></div>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Juan Pérez"
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
            </div>
            @error('name') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none"><i class="fas fa-envelope text-gray-400 text-sm"></i></div>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="tu@email.com"
                       class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
            </div>
            @error('email') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
        </div>

        <div>
            <label for="country" class="block text-sm font-semibold text-gray-700 mb-1.5">País</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none"><i class="fas fa-globe-americas text-gray-400 text-sm"></i></div>
                <select id="country" name="country" required
                        class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm appearance-none">
                    <option value="">Selecciona tu país</option>
                    @php
                        $countries = [
                            'Argentina' => '🇦🇷',
                            'Bolivia' => '🇧🇴',
                            'Chile' => '🇨🇱',
                            'Colombia' => '🇨🇴',
                            'Costa Rica' => '🇨🇷',
                            'Cuba' => '🇨🇺',
                            'Ecuador' => '🇪🇨',
                            'El Salvador' => '🇸🇻',
                            'España' => '🇪🇸',
                            'Guatemala' => '🇬🇹',
                            'Honduras' => '🇭🇳',
                            'México' => '🇲🇽',
                            'Nicaragua' => '🇳🇮',
                            'Panamá' => '🇵🇦',
                            'Paraguay' => '🇵🇾',
                            'Perú' => '🇵🇪',
                            'Puerto Rico' => '🇵🇷',
                            'República Dominicana' => '🇩🇴',
                            'Uruguay' => '🇺🇾',
                            'Venezuela' => '🇻🇪',
                            'Estados Unidos' => '🇺🇸',
                            'Otro' => '🌍',
                        ];
                    @endphp
                    @foreach($countries as $country => $flag)
                        <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>{{ $flag }} {{ $country }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none"><i class="fas fa-chevron-down text-gray-400 text-xs"></i></div>
            </div>
            @error('country') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Contraseña</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none"><i class="fas fa-lock text-gray-400 text-sm"></i></div>
                    <input :type="showPass ? 'text' : 'password'" id="password" name="password" required placeholder="••••••••"
                           class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                    <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas" :class="showPass ? 'fa-eye-slash' : 'fa-eye'" style="font-size: 13px"></i>
                    </button>
                </div>
                @error('password') <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Confirmar</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none"><i class="fas fa-shield-alt text-gray-400 text-sm"></i></div>
                    <input :type="showConf ? 'text' : 'password'" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"
                           class="w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                    <button type="button" @click="showConf = !showConf" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas" :class="showConf ? 'fa-eye-slash' : 'fa-eye'" style="font-size: 13px"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-start gap-2">
            <input type="checkbox" required class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500 mt-0.5">
            <span class="text-xs text-gray-500">Acepto los <a href="{{ route('legal.terms') }}" target="_blank" class="text-primary-600 hover:underline">términos de servicio</a> y la <a href="{{ route('legal.privacy') }}" target="_blank" class="text-primary-600 hover:underline">política de privacidad</a></span>
        </div>

        <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
            <i class="fas fa-rocket mr-2"></i> Crear Cuenta Gratis
        </button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
        <div class="relative flex justify-center text-xs"><span class="bg-white px-4 text-gray-400">o</span></div>
    </div>

    <p class="text-center text-sm text-gray-500">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold">Inicia sesión</a>
    </p>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
