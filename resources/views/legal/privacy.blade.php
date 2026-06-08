@extends('layouts.legal')
@section('title', 'Política de Privacidad')
@section('meta_description', 'Política de privacidad y tratamiento de datos personales en Colmi CV.')
@section('icon', 'fas fa-shield-alt')
@section('heading', 'Política de Privacidad')

@section('content')

{{-- Intro --}}
<div class="pb-6">
    <div class="flex items-start gap-3 bg-primary-50 rounded-xl px-4 py-3.5">
        <i class="fas fa-shield-alt text-primary-500 mt-0.5 flex-shrink-0"></i>
        <p class="text-sm text-primary-900">En <strong>Colmi CV</strong> nos tomamos muy en serio la protección de tus datos. Esta política describe qué recopilamos, cómo lo usamos y cuáles son tus derechos. Responsable del tratamiento: <a href="mailto:contacto@colmi.cl" class="underline">contacto@colmi.cl</a>.</p>
    </div>
</div>

{{-- 1. Datos que Recopilamos --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-database text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Datos que Recopilamos</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2.5">Datos que tú nos das</p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Nombre, email y país al registrarte
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Contraseña (almacenada encriptada)
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Contenido de tus CVs (experiencia, educación, habilidades)
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Mensajes de contacto y soporte
                        </li>
                    </ul>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2.5">Datos automáticos</p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Dirección IP
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Tipo de navegador y dispositivo
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Páginas visitadas y duración de sesión
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Cookies técnicas de sesión
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Cómo Usamos tus Datos --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-cog text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Cómo Usamos tus Datos</h2>
            <ul class="space-y-2">
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Prestación del servicio:</strong> crear y gestionar tu cuenta, generar y descargar CVs</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Asistencia IA:</strong> enviar tu texto a servicios de IA para generar sugerencias de redacción</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Comunicaciones:</strong> verificación de email, restablecimiento de contraseña y notificaciones</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Pagos:</strong> procesar suscripciones vía PayPal (no almacenamos datos de tarjetas)</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Mejora:</strong> analizar el uso de la plataforma para optimizar la experiencia</span>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- 3. Con Quién Compartimos --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-share-alt text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-2">Con Quién Compartimos</h2>
            <div class="mb-3 inline-flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2">
                <i class="fas fa-check-circle text-green-600 text-xs"></i>
                <span class="text-sm text-green-800 font-medium">No vendemos ni alquilamos tus datos personales</span>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Solo compartimos información cuando es necesario:</p>
            <ul class="space-y-2">
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Proveedores de IA:</strong> solo el texto necesario para generar sugerencias, sin datos identificativos</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">PayPal:</strong> para procesar pagos de suscripciones</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Hosting:</strong> nuestro proveedor de alojamiento para el funcionamiento técnico</span>
                </li>
                <li class="flex items-start gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0 mt-0.5"></i>
                    <span><strong class="text-gray-800">Obligación legal:</strong> si la ley lo requiere o para proteger nuestros derechos</span>
                </li>
            </ul>
        </div>
    </div>
</div>

{{-- 4. Seguridad y Retención --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-lock text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Seguridad y Retención</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2.5">Medidas de seguridad</p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Contraseñas con hash bcrypt
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Conexión HTTPS/SSL cifrada
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Protección CSRF en formularios
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Rate limiting en endpoints sensibles
                        </li>
                    </ul>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2.5">Retención de datos</p>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Cuenta activa: mientras uses el servicio
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            CVs: hasta que los elimines
                        </li>
                        <li class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                            Logs del sistema: máximo 90 días
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 5. Tus Derechos --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-hand-paper text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Tus Derechos</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                <div class="bg-gray-50 rounded-lg px-3 py-2.5 text-center">
                    <i class="fas fa-eye text-primary-500 text-sm mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Acceso</p>
                    <p class="text-xs text-gray-500">Ver tus datos</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2.5 text-center">
                    <i class="fas fa-edit text-primary-500 text-sm mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Rectificación</p>
                    <p class="text-xs text-gray-500">Corregir errores</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2.5 text-center">
                    <i class="fas fa-trash-alt text-primary-500 text-sm mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Eliminación</p>
                    <p class="text-xs text-gray-500">Borrar tu cuenta</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2.5 text-center">
                    <i class="fas fa-download text-primary-500 text-sm mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Portabilidad</p>
                    <p class="text-xs text-gray-500">Exportar datos</p>
                </div>
                <div class="bg-gray-50 rounded-lg px-3 py-2.5 text-center">
                    <i class="fas fa-ban text-primary-500 text-sm mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Oposición</p>
                    <p class="text-xs text-gray-500">Limitar uso</p>
                </div>
            </div>
            <p class="mt-4 text-sm text-gray-500">Para ejercer cualquiera de estos derechos, escríbenos a <a href="mailto:contacto@colmi.cl" class="text-primary-600 hover:underline">contacto@colmi.cl</a>.</p>
        </div>
    </div>
</div>

{{-- Contacto CTA --}}
<div class="pt-6">
    <div class="bg-primary-50 rounded-xl p-6">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-envelope text-primary-600 text-sm"></i>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 mb-0.5">Menores de edad y cambios en esta política</p>
                <p class="text-sm text-gray-600 mb-3">Colmi CV no está dirigido a menores de 16 años. Esta política puede actualizarse periódicamente — te recomendamos revisarla regularmente. Para cualquier consulta sobre privacidad:</p>
                <a href="mailto:contacto@colmi.cl" class="inline-flex items-center gap-2 bg-primary-600 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-envelope text-xs"></i>
                    contacto@colmi.cl
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
