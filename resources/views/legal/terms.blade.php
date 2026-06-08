@extends('layouts.legal')
@section('title', 'Términos de Servicio')
@section('meta_description', 'Términos y condiciones de uso de Colmi CV, el generador de CV con IA.')
@section('icon', 'fas fa-file-contract')
@section('heading', 'Términos de Servicio')

@section('content')

{{-- Intro --}}
<div class="pb-6">
    <div class="flex items-start gap-3 bg-primary-50 rounded-xl px-4 py-3.5">
        <i class="fas fa-info-circle text-primary-500 mt-0.5 flex-shrink-0"></i>
        <p class="text-sm text-primary-900">Al acceder o usar <strong>Colmi CV</strong> confirmas que has leído y aceptas estos términos. Si no estás de acuerdo, no utilices la plataforma.</p>
    </div>
</div>

{{-- 1. Descripción del Servicio --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-file-alt text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Descripción del Servicio</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Colmi CV es una plataforma web accesible desde <a href="https://colmi.cl" class="text-primary-600 hover:underline">colmi.cl</a> que te permite:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Crear currículums vitae profesionales con múltiples plantillas
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Redactar contenido con asistencia de inteligencia artificial
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Descargar tu CV en formato PDF y analizarlo con IA
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- 2. Tu Cuenta --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-user text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Tu Cuenta</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Al registrarte, debes proporcionar información veraz. Eres responsable de:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Mantener la confidencialidad de tu contraseña
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Toda la actividad que ocurra bajo tu cuenta
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Notificarnos de inmediato ante cualquier uso no autorizado
                </li>
            </ul>
            <p class="mt-3 text-sm text-gray-500">Nos reservamos el derecho de suspender cuentas que violen estos términos.</p>
        </div>
    </div>
</div>

{{-- 3. Planes y Pagos --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-credit-card text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Planes y Pagos</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Ofrecemos planes gratuitos y de pago. Al suscribirte a un plan de pago:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    El cobro se realiza de forma segura a través de <strong>PayPal</strong>
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Los precios son los vigentes al momento de la suscripción
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Los precios pueden cambiar con previo aviso
                </li>
            </ul>
            <div class="mt-3 flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
                <i class="fas fa-exclamation-triangle text-amber-500 text-xs mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-amber-800">No se realizan reembolsos una vez procesado el pago, salvo excepciones a nuestra discreción.</p>
            </div>
        </div>
    </div>
</div>

{{-- 4. Uso Aceptable --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-shield-alt text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Uso Aceptable</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Queda estrictamente prohibido:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-times text-red-400 text-xs w-4 flex-shrink-0"></i>
                    Usar la plataforma con fines ilegales o no autorizados
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-times text-red-400 text-xs w-4 flex-shrink-0"></i>
                    Intentar acceder a cuentas de otros usuarios
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-times text-red-400 text-xs w-4 flex-shrink-0"></i>
                    Realizar ingeniería inversa o vulnerar la seguridad del sistema
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-times text-red-400 text-xs w-4 flex-shrink-0"></i>
                    Publicar contenido ofensivo o que infrinja derechos de terceros
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-times text-red-400 text-xs w-4 flex-shrink-0"></i>
                    Usar bots o scripts automatizados sin autorización
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- 5. Propiedad y Contenido IA --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-copyright text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Propiedad Intelectual y Contenido IA</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">El contenido de tu CV te pertenece. Sin embargo:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    La plataforma, diseño, código y plantillas son propiedad de Colmi CV
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Las plantillas no pueden copiarse ni distribuirse fuera de su uso previsto
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    El contenido generado por IA es una sugerencia — tú eres responsable de validarlo
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- 6. Responsabilidad --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-balance-scale text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Responsabilidad y Disponibilidad</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">El servicio se proporciona <em>"tal cual"</em>. Nos esforzamos por mantener la plataforma disponible 24/7, pero no garantizamos disponibilidad ininterrumpida.</p>
            <div class="flex items-start gap-2.5 bg-gray-50 rounded-lg px-4 py-3">
                <i class="fas fa-info-circle text-gray-400 text-xs mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-gray-600">Colmi CV no se hace responsable por daños indirectos, incidentales o consecuentes derivados del uso de la plataforma.</p>
            </div>
        </div>
    </div>
</div>

{{-- 7. Modificaciones, Terminación y Ley --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-sync-alt text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Modificaciones y Terminación</h2>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Podemos modificar estos términos en cualquier momento publicando los cambios aquí
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    El uso continuado de la plataforma constituye aceptación de los cambios
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Puedes eliminar tu cuenta escribiéndonos a cualquier momento
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Estos términos se rigen por la ley chilena — tribunales de Santiago
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- Contacto CTA --}}
<div class="pt-6">
    <div class="bg-primary-50 rounded-xl p-6 text-center">
        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-envelope text-primary-600 text-sm"></i>
        </div>
        <p class="text-sm font-semibold text-gray-900 mb-1">¿Tienes preguntas sobre estos términos?</p>
        <p class="text-sm text-gray-500 mb-4">Escríbenos y te responderemos a la brevedad.</p>
        <a href="mailto:contacto@colmi.cl" class="inline-flex items-center gap-2 bg-primary-600 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-primary-700 transition">
            <i class="fas fa-envelope text-xs"></i>
            contacto@colmi.cl
        </a>
    </div>
</div>

@endsection
