@extends('layouts.app')
@section('title', 'Contáctanos')
@section('meta_description', 'Contáctate con el equipo de Colmi CV. Te responderemos lo antes posible.')

@section('content')

{{-- Hero --}}
<div class="bg-gradient-to-br from-primary-600 via-primary-700 to-indigo-800 py-14">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-16 h-16 bg-white/15 rounded-2xl flex items-center justify-center mx-auto mb-5 ring-1 ring-white/20">
            <i class="fas fa-envelope text-white text-2xl"></i>
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-3 tracking-tight">¿Cómo podemos ayudarte?</h1>
        <p class="text-primary-200 text-base sm:text-lg max-w-xl mx-auto leading-relaxed">
            Nuestro equipo está aquí para resolver tus dudas sobre Colmi CV. Escríbenos y te responderemos pronto.
        </p>
    </div>
</div>

{{-- Content --}}
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid lg:grid-cols-5 gap-8 items-start">

        {{-- Left: Info cards --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Email --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-envelope text-primary-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm mb-1">Email directo</h3>
                    <a href="mailto:contacto@colmi.cl" class="text-sm text-primary-600 hover:underline">contacto@colmi.cl</a>
                    <p class="text-xs text-gray-400 mt-1">Para consultas fuera de la plataforma</p>
                </div>
            </div>

            {{-- Response time --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clock text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm mb-1">Tiempo de respuesta</h3>
                    <p class="text-sm text-gray-600">Menos de 24 horas hábiles</p>
                    <p class="text-xs text-gray-400 mt-1">Lunes a viernes · 9:00 - 18:00 hrs</p>
                </div>
            </div>

            {{-- ColmiBot --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-indigo-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm mb-1">¿Necesitas respuesta ya?</h3>
                    <p class="text-sm text-gray-600 mb-2">Consulta a ColmiBot, nuestro asistente de IA disponible 24/7.</p>
                    <button onclick="document.querySelector('[x-data]').__x.$data.open = true"
                            class="text-xs font-medium text-indigo-600 hover:text-indigo-700 transition flex items-center gap-1">
                        Abrir ColmiBot <i class="fas fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            {{-- FAQ --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-start gap-4">
                <div class="w-11 h-11 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-circle-question text-amber-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm mb-1">Preguntas frecuentes</h3>
                    <p class="text-sm text-gray-600 mb-2">Muchas dudas ya tienen respuesta en nuestra sección FAQ.</p>
                    <a href="{{ route('home') }}#faq"
                       class="text-xs font-medium text-amber-600 hover:text-amber-700 transition flex items-center gap-1">
                        Ver FAQ <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Right: Form --}}
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8"
                 x-data="{ subject: '', chars: 0 }">

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Envíanos un mensaje</h2>
                    <p class="text-sm text-gray-500 mt-1">Completa el formulario y te responderemos a la brevedad.</p>
                </div>

                <form method="POST" action="{{ route('contact.send') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tu correo <span class="text-gray-400 font-normal">(cuenta registrada)</span>
                        </label>
                        <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5">
                            <div class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-primary-600 text-xs"></i>
                            </div>
                            <span class="text-sm text-gray-600">{{ auth()->user()->email }}</span>
                            <span class="ml-auto text-[10px] bg-green-100 text-green-700 font-medium px-2 py-0.5 rounded-full">Verificado</span>
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-700 mb-1.5">Asunto</label>

                        {{-- Quick category chips --}}
                        <div class="flex flex-wrap gap-2 mb-2.5">
                            <button type="button" @click="subject = 'Problema técnico'"
                                    :class="subject === 'Problema técnico' ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-primary-50 hover:text-primary-700'"
                                    class="text-xs border px-3 py-1.5 rounded-full transition font-medium">
                                🔧 Problema técnico
                            </button>
                            <button type="button" @click="subject = 'Consulta sobre planes'"
                                    :class="subject === 'Consulta sobre planes' ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-primary-50 hover:text-primary-700'"
                                    class="text-xs border px-3 py-1.5 rounded-full transition font-medium">
                                💰 Consulta sobre planes
                            </button>
                            <button type="button" @click="subject = 'Sugerencia de mejora'"
                                    :class="subject === 'Sugerencia de mejora' ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-primary-50 hover:text-primary-700'"
                                    class="text-xs border px-3 py-1.5 rounded-full transition font-medium">
                                💡 Sugerencia
                            </button>
                            <button type="button" @click="subject = 'Error en mi CV'"
                                    :class="subject === 'Error en mi CV' ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-primary-50 hover:text-primary-700'"
                                    class="text-xs border px-3 py-1.5 rounded-full transition font-medium">
                                📄 Error en mi CV
                            </button>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" id="subject" name="subject" x-model="subject"
                                   required maxlength="255"
                                   placeholder="¿En qué podemos ayudarte?"
                                   class="w-full pl-10 pr-4 py-2.5 border @error('subject') border-red-300 bg-red-50 @else border-gray-200 bg-gray-50 hover:bg-white @enderror rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm">
                        </div>
                        @error('subject')
                            <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-1.5">Mensaje</label>
                        <textarea id="message" name="message" required maxlength="2000" rows="6"
                                  placeholder="Describe tu consulta con el mayor detalle posible para que podamos ayudarte mejor..."
                                  @input="chars = $event.target.value.length"
                                  class="w-full px-4 py-3 border @error('message') border-red-300 bg-red-50 @else border-gray-200 bg-gray-50 hover:bg-white @enderror rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition text-sm resize-none leading-relaxed"></textarea>
                        <div class="flex items-center justify-between mt-1.5">
                            <p class="text-xs text-gray-400">Sé detallado para que podamos ayudarte mejor</p>
                            <p class="text-xs" :class="chars > 1800 ? 'text-red-400 font-medium' : 'text-gray-400'" x-text="chars + ' / 2000'">0 / 2000</p>
                        </div>
                        @error('message')
                            <p class="text-xs text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white py-3.5 px-6 rounded-xl font-bold text-sm transition shadow-sm shadow-primary-200/50 flex items-center justify-center gap-2.5">
                        <i class="fas fa-paper-plane"></i>
                        Enviar mensaje
                    </button>

                    <p class="text-center text-xs text-gray-400">
                        Al enviar, aceptas que usemos tu información para responder tu consulta según nuestra
                        <a href="{{ route('legal.privacy') }}" class="text-primary-600 hover:underline">Política de Privacidad</a>.
                    </p>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
