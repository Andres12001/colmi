@extends('layouts.legal')
@section('title', 'Política de Cookies')
@section('meta_description', 'Información sobre el uso de cookies en Colmi CV.')
@section('icon', 'fas fa-cookie-bite')
@section('heading', 'Política de Cookies')

@section('content')

{{-- Intro --}}
<div class="pb-6">
    <div class="flex items-start gap-3 bg-primary-50 rounded-xl px-4 py-3.5">
        <i class="fas fa-info-circle text-primary-500 mt-0.5 flex-shrink-0"></i>
        <p class="text-sm text-primary-900">Las cookies son pequeños archivos de texto que se almacenan en tu navegador para que el sitio pueda recordar tu sesión y preferencias. A continuación te explicamos exactamente cuáles usamos.</p>
    </div>
</div>

{{-- 1. Cookies Esenciales --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-cookie-bite text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-3 mb-3">
                <h2 class="text-base font-semibold text-gray-900">Cookies Esenciales</h2>
                <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full">
                    <i class="fas fa-lock text-xs"></i> No desactivables
                </span>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed mb-4">Son estrictamente necesarias para el funcionamiento de la plataforma. Sin ellas no podrías iniciar sesión ni usar el servicio.</p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border border-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 border-b border-gray-200 text-xs uppercase tracking-wide">Cookie</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 border-b border-gray-200 text-xs uppercase tracking-wide">Propósito</th>
                            <th class="text-left px-4 py-3 font-semibold text-gray-700 border-b border-gray-200 text-xs uppercase tracking-wide">Duración</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-primary-600 font-medium">colmi_cv_session</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Mantener tu sesión de usuario activa</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-md">2 horas</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-primary-600 font-medium">XSRF-TOKEN</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Protección contra ataques CSRF</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-md">2 horas</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-primary-600 font-medium">remember_web_*</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Recordar sesión si marcaste "Recordarme"</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-md">5 años</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-xs text-primary-600 font-medium">maintenance_bypass</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Acceso admin durante mantenimiento</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-md">Sesión</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- 2. Terceros y Cloudflare --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-globe text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Terceros y Cloudflare</h2>
            <div class="mb-4 inline-flex items-center gap-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2">
                <i class="fas fa-check-circle text-green-600 text-xs"></i>
                <span class="text-sm text-green-800 font-medium">No usamos cookies de seguimiento, analíticas ni publicitarias</span>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Nuestro sitio usa <strong>Cloudflare</strong> como CDN y protección DDoS. Cloudflare puede establecer cookies técnicas para:</p>
            <ul class="space-y-2">
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Distinguir tráfico legítimo de tráfico malicioso
                </li>
                <li class="flex items-center gap-2.5 text-sm text-gray-600">
                    <i class="fas fa-check text-primary-500 text-xs w-4 flex-shrink-0"></i>
                    Aplicar configuraciones de seguridad en tiempo real
                </li>
            </ul>
            <p class="mt-3 text-sm text-gray-500">Estas cookies no rastrean tu actividad personal. Si en el futuro incorporamos analíticas (ej. Google Analytics), actualizaremos esta política y solicitaremos tu consentimiento.</p>
        </div>
    </div>
</div>

{{-- 3. Gestión de Cookies --}}
<div class="py-6">
    <div class="flex items-start gap-4">
        <div class="flex-shrink-0 w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center">
            <i class="fas fa-sliders-h text-primary-600 text-sm"></i>
        </div>
        <div class="flex-1">
            <h2 class="text-base font-semibold text-gray-900 mb-3">Gestionar Cookies</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-3">Puedes gestionar las cookies desde la configuración de tu navegador:</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-4">
                <a href="#" onclick="return false" class="bg-gray-50 rounded-lg px-3 py-2.5 text-center cursor-default">
                    <i class="fab fa-chrome text-gray-400 text-lg mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Chrome</p>
                    <p class="text-xs text-gray-500">Configuración → Privacidad → Cookies</p>
                </a>
                <a href="#" onclick="return false" class="bg-gray-50 rounded-lg px-3 py-2.5 text-center cursor-default">
                    <i class="fab fa-firefox text-gray-400 text-lg mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Firefox</p>
                    <p class="text-xs text-gray-500">Opciones → Privacidad → Cookies</p>
                </a>
                <a href="#" onclick="return false" class="bg-gray-50 rounded-lg px-3 py-2.5 text-center cursor-default">
                    <i class="fab fa-safari text-gray-400 text-lg mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Safari</p>
                    <p class="text-xs text-gray-500">Preferencias → Privacidad</p>
                </a>
                <a href="#" onclick="return false" class="bg-gray-50 rounded-lg px-3 py-2.5 text-center cursor-default">
                    <i class="fab fa-edge text-gray-400 text-lg mb-1"></i>
                    <p class="text-xs font-medium text-gray-700">Edge</p>
                    <p class="text-xs text-gray-500">Configuración → Privacidad → Cookies</p>
                </a>
            </div>
            <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-lg px-4 py-3">
                <i class="fas fa-exclamation-triangle text-amber-500 text-xs mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-amber-800">Si desactivas las cookies esenciales, no podrás iniciar sesión ni usar las funciones principales de Colmi CV.</p>
            </div>
        </div>
    </div>
</div>

{{-- Contacto CTA --}}
<div class="pt-6">
    <div class="bg-primary-50 rounded-xl p-6 text-center">
        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-envelope text-primary-600 text-sm"></i>
        </div>
        <p class="text-sm font-semibold text-gray-900 mb-1">¿Dudas sobre el uso de cookies?</p>
        <p class="text-sm text-gray-500 mb-4">Esta política puede actualizarse si incorporamos nuevas cookies. Te recomendamos revisarla periódicamente.</p>
        <a href="mailto:contacto@colmi.cl" class="inline-flex items-center gap-2 bg-primary-600 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-primary-700 transition">
            <i class="fas fa-envelope text-xs"></i>
            contacto@colmi.cl
        </a>
    </div>
</div>

@endsection
