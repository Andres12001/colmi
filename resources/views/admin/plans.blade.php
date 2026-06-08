@extends('layouts.admin')
@section('title', 'Planes')
@section('page-title', 'Gestión de Planes')
@section('page-description', 'Edita precios, límites y estado de los planes')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @foreach($plans as $plan)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <!-- Plan Header -->
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    @php
                        $icons = ['gratuito' => 'fa-gift', 'premium' => 'fa-gem', 'ilimitado' => 'fa-infinity'];
                        $colors = ['gratuito' => 'blue', 'premium' => 'purple', 'ilimitado' => 'amber'];
                        $icon = $icons[$plan->slug] ?? 'fa-tag';
                        $color = $colors[$plan->slug] ?? 'gray';
                    @endphp
                    <div class="w-10 h-10 bg-{{ $color }}-100 rounded-lg flex items-center justify-center">
                        <i class="fas {{ $icon }} text-{{ $color }}-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">{{ $plan->name }}</h3>
                        <p class="text-xs text-gray-400">{{ $plan->subscriptions_count }} suscripciones activas</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full font-semibold {{ $plan->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $plan->is_active ? 'Activo' : 'Inactivo' }}
                </span>
            </div>

            <!-- Edit Form -->
            <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="p-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $plan->name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary-500 focus:border-primary-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Precio PayPal (USD)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price) }}"
                                   class="w-full border border-gray-300 rounded-lg pl-7 pr-3 py-2 text-sm focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Máx. CVs</label>
                        <input type="number" name="max_cvs" value="{{ old('max_cvs', $plan->max_cvs) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary-500 focus:border-primary-500">
                        @error('max_cvs') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if($plan->slug !== 'gratuito')
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">
                        Precio Mercado Pago (CLP)
                        <span class="ml-1 text-blue-500 normal-case font-normal">— Para Chile</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">$</span>
                        <input type="number" step="1" name="mp_price" value="{{ old('mp_price', $plan->mpPrice?->price) }}"
                               placeholder="Ej: 4990"
                               class="w-full border border-gray-300 rounded-lg pl-7 pr-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Dejar vacío para deshabilitar MP en este plan</p>
                    @error('mp_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Máx. Descargas/día</label>
                    <input type="number" name="max_downloads_per_day" value="{{ old('max_downloads_per_day', $plan->max_downloads_per_day) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-primary-500 focus:border-primary-500">
                    @error('max_downloads_per_day') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-2 bg-gray-50 rounded-lg px-3 py-2.5">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="active_{{ $plan->id }}"
                           {{ $plan->is_active ? 'checked' : '' }}
                           class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="active_{{ $plan->id }}" class="text-sm text-gray-700 font-medium">Plan activo</label>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-gray-800 transition">
                    <i class="fas fa-save mr-1.5"></i> Guardar Cambios
                </button>
            </form>

            <!-- Features -->
            @if($plan->features)
            <div class="border-t border-gray-100 px-5 py-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Características</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($plan->features as $feature)
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-md">{{ $feature }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
