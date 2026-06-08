@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
    .dot-bg {
        background-color: #f1f5f9;
        background-image: radial-gradient(circle at 1px 1px, #cbd5e1 1px, transparent 0);
        background-size: 24px 24px;
    }
    .hero-wrap {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #1e3a8a 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-wrap::before {
        content: '';
        position: absolute;
        top: -100px; right: -100px;
        width: 450px; height: 450px;
        background: radial-gradient(circle, rgba(99,102,241,.25) 0%, transparent 65%);
        pointer-events: none;
    }
    .hero-wrap::after {
        content: '';
        position: absolute;
        bottom: -80px; left: 0;
        width: 350px; height: 350px;
        background: radial-gradient(circle, rgba(59,130,246,.18) 0%, transparent 65%);
        pointer-events: none;
    }
    .stat-divider { width: 1px; height: 36px; background: rgba(255,255,255,.1); }
    .panel {
        background: white;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: box-shadow .2s ease;
    }
    .panel:hover { box-shadow: 0 8px 30px rgba(0,0,0,.07); }
    .cv-tile {
        background: white;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,.05);
        transition: all .25s cubic-bezier(.4,0,.2,1);
    }
    .cv-tile:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 45px rgba(0,0,0,.12);
        border-color: #bfdbfe;
    }
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: white;
        transition: all .2s ease;
        text-decoration: none;
    }
    .sidebar-link:hover { transform: translateX(3px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }
    .new-cv-tile {
        border-radius: 16px;
        border: 2px dashed #cbd5e1;
        background: transparent;
        transition: all .2s ease;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }
    .new-cv-tile:hover {
        border-color: #93c5fd;
        background: rgba(239,246,255,.6);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen">

    {{-- ╔══════════════════════════╗ --}}
    {{-- ║         HERO             ║ --}}
    {{-- ╚══════════════════════════╝ --}}
    <div class="hero-wrap px-4 sm:px-6 lg:px-8 py-10 pb-14">
        <div class="max-w-7xl mx-auto relative z-10">

            {{-- Usuario + CTA --}}
            <div class="flex items-start sm:items-center justify-between gap-4 mb-10">
                <div class="flex items-center gap-4">
                    <div class="relative flex-shrink-0">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-400 to-violet-500 flex items-center justify-center text-white text-xl font-black border border-white/20 shadow-xl shadow-black/30">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-400 rounded-full border-2 border-[#1e1b4b] block"></span>
                    </div>
                    <div>
                        @php $hour = now()->hour; @endphp
                        <p class="text-indigo-300 text-xs font-medium mb-0.5">
                            {{ $hour < 12 ? '🌅 Buenos días' : ($hour < 18 ? '☀️ Buenas tardes' : '🌙 Buenas noches') }}
                        </p>
                        <h1 class="text-2xl sm:text-3xl font-black text-white leading-none tracking-tight">
                            {{ auth()->user()->name }}
                        </h1>
                        <p class="text-indigo-400 text-xs mt-1">Tu carrera profesional, potenciada por IA</p>
                    </div>
                </div>
                <a href="{{ route('cvs.create') }}"
                   class="flex-shrink-0 inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-400 active:bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold transition text-sm shadow-lg shadow-blue-900/40">
                    <i class="fas fa-plus text-xs"></i> Nuevo CV
                </a>
            </div>

            {{-- Stats como tira de números — no hay tarjetas separadas --}}
            <div class="flex flex-wrap items-center gap-6 sm:gap-10 pt-7 border-t border-white/10">

                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-white leading-none">{{ $cvs->count() }}</span>
                    <div class="leading-tight">
                        <p class="text-indigo-200 text-xs font-semibold">CVs</p>
                        @if($plan && $plan->max_cvs != 999)
                        <p class="text-indigo-500 text-[10px]">de {{ $plan->max_cvs }}</p>
                        @endif
                    </div>
                </div>

                <div class="stat-divider hidden sm:block"></div>

                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-white leading-none">{{ $downloadsToday }}</span>
                    <div class="leading-tight">
                        <p class="text-indigo-200 text-xs font-semibold">Descargas hoy</p>
                        @if($plan && $plan->max_downloads_per_day != 999)
                        <p class="text-indigo-500 text-[10px]">de {{ $plan->max_downloads_per_day }}</p>
                        @endif
                    </div>
                </div>

                <div class="stat-divider hidden sm:block"></div>

                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-white leading-none">{{ $analyses->count() }}</span>
                    <div class="leading-tight">
                        <p class="text-indigo-200 text-xs font-semibold">Análisis IA</p>
                    </div>
                </div>

                <div class="stat-divider hidden sm:block"></div>

                <div class="inline-flex items-center gap-2 bg-yellow-400 px-4 py-1.5 rounded-full shadow-lg shadow-yellow-500/20">
                    <i class="fas fa-crown text-gray-900 text-xs"></i>
                    <span class="text-gray-900 text-sm font-black">{{ $plan ? $plan->name : 'Gratuito' }}</span>
                </div>

            </div>
        </div>
    </div>

    {{-- ╔══════════════════════════════════════════╗ --}}
    {{-- ║  CONTENIDO PRINCIPAL  (curva suave)      ║ --}}
    {{-- ╚══════════════════════════════════════════╝ --}}
    <div class="dot-bg pb-14 relative -mt-8" style="border-radius: 32px 32px 0 0; box-shadow: 0 -8px 24px -8px rgba(15,23,42,.4);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">

            {{-- Grid: 2/3 galería + 1/3 sidebar --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">

                {{-- ┌────────────────────────────────┐ --}}
                {{-- │   GALERÍA DE CVs (columna 2/3) │ --}}
                {{-- └────────────────────────────────┘ --}}
                <div class="lg:col-span-2">

                    {{-- Header sección --}}
                    <div class="flex items-center justify-between mb-4 pt-2">
                        <div>
                            <h2 class="text-xl font-black text-gray-900 leading-none">Mis CVs</h2>
                            @if($cvs->count() > 0)
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $cvs->count() }} {{ $cvs->count() === 1 ? 'currículum' : 'currículums' }}
                            </p>
                            @endif
                        </div>
                        @if($cvs->count() > 0)
                        <a href="{{ route('cvs.index') }}"
                           class="text-sm font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1 group transition">
                            Ver todos
                            <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        @endif
                    </div>

                    @if($cvs->isEmpty())
                    <div class="bg-white rounded-2xl border border-gray-200 text-center py-14 px-6 shadow-sm">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-alt text-blue-500 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Sin CVs aún</h3>
                        <p class="text-gray-500 text-sm mb-6 max-w-xs mx-auto">
                            Crea tu primer currículum profesional con IA en minutos
                        </p>
                        <a href="{{ route('cvs.create') }}"
                           class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-plus"></i> Crear CV
                        </a>
                    </div>
                    @else
                    <div class="grid grid-cols-2 gap-4">

                        @foreach($cvs->take(6) as $cv)
                        @php
                            $slug     = $cv->template->slug ?? '';
                            $name     = $cv->personal_info['full_name'] ?? '';
                            $jobTitle = $cv->personal_info['title'] ?? '';
                            $email    = $cv->personal_info['email'] ?? '';
                        @endphp
                        <div class="cv-tile group relative flex flex-col">

                            {{-- Preview miniatura --}}
                            <div class="relative overflow-hidden flex-shrink-0" style="height:240px;">
                                <a href="{{ route('cvs.edit', $cv) }}" class="block w-full h-full" style="pointer-events:auto;">
                                    <div style="pointer-events:none;overflow:hidden;height:240px;">

                                        @if($slug === 'profesional-clasico')
                                        <div style="padding:20px 22px;font-family:'Inter',sans-serif;background:white;min-height:240px;">
                                            <div style="text-align:center;border-bottom:3px solid #1a56db;padding-bottom:10px;margin-bottom:12px;">
                                                <div style="font-size:16px;font-weight:800;color:#111827;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:10px;font-weight:500;color:#1a56db;margin-top:2px;">{{ $jobTitle }}</div>@endif
                                                @if($email)<div style="font-size:8px;color:#9ca3af;margin-top:4px;">{{ $email }}</div>@endif
                                            </div>
                                            <div style="margin-bottom:10px;">
                                                <div style="font-size:7px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1a56db;border-bottom:1px solid #e5e7eb;padding-bottom:2px;margin-bottom:5px;">Experiencia Laboral</div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:85%;margin-bottom:3px;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:70%;"></div>
                                            </div>
                                            <div style="margin-bottom:10px;">
                                                <div style="font-size:7px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1a56db;border-bottom:1px solid #e5e7eb;padding-bottom:2px;margin-bottom:5px;">Educación</div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:75%;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:55%;"></div>
                                            </div>
                                            <div>
                                                <div style="font-size:7px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1a56db;border-bottom:1px solid #e5e7eb;padding-bottom:2px;margin-bottom:5px;">Habilidades</div>
                                                <div style="display:flex;gap:3px;flex-wrap:wrap;">
                                                    <span style="font-size:7px;padding:1px 6px;border-radius:9999px;background:#eff6ff;color:#2563eb;">Skill 1</span>
                                                    <span style="font-size:7px;padding:1px 6px;border-radius:9999px;background:#eff6ff;color:#2563eb;">Skill 2</span>
                                                    <span style="font-size:7px;padding:1px 6px;border-radius:9999px;background:#eff6ff;color:#2563eb;">Skill 3</span>
                                                </div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'moderno-azul')
                                        <div style="display:flex;font-family:'Inter',sans-serif;min-height:240px;">
                                            <div style="width:36%;background:#1e40af;padding:18px 12px;color:white;flex-shrink:0;">
                                                <div style="width:40px;height:40px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-size:16px;font-weight:800;">{{ strtoupper(substr($name ?: 'U',0,1)) }}</div>
                                                <div style="text-align:center;margin-bottom:12px;">
                                                    <div style="font-size:9px;font-weight:700;line-height:1.3;">{{ $name ?: 'Tu Nombre' }}</div>
                                                    @if($jobTitle)<div style="font-size:7px;opacity:.8;margin-top:2px;">{{ $jobTitle }}</div>@endif
                                                </div>
                                                <div style="font-size:7px;opacity:.6;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Skills</div>
                                                <div style="height:5px;background:rgba(255,255,255,.15);border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:rgba(255,255,255,.15);border-radius:3px;margin-bottom:3px;width:85%;"></div>
                                                <div style="height:5px;background:rgba(255,255,255,.15);border-radius:3px;width:70%;"></div>
                                            </div>
                                            <div style="flex:1;padding:18px 14px;background:white;">
                                                <div style="font-size:7px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid #1e40af;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:85%;margin-bottom:8px;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:75%;margin-bottom:8px;"></div>
                                                <div style="font-size:7px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid #1e40af;padding-bottom:2px;margin-bottom:6px;">Educación</div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:80%;"></div>
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:60%;"></div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'minimalista')
                                        <div style="padding:22px 20px;font-family:Georgia,serif;background:white;min-height:240px;">
                                            <div style="margin-bottom:14px;">
                                                <div style="font-size:18px;font-weight:300;color:#111;letter-spacing:-.5px;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:9px;color:#9ca3af;margin-top:3px;font-style:italic;">{{ $jobTitle }}</div>@endif
                                                <div style="width:32px;height:1px;background:#d1d5db;margin-top:10px;"></div>
                                            </div>
                                            <div style="font-size:7px;font-weight:600;text-transform:uppercase;letter-spacing:2px;color:#9ca3af;margin-bottom:6px;">Experiencia</div>
                                            <div style="padding-left:8px;border-left:2px solid #e5e7eb;margin-bottom:8px;">
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:80%;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:60%;"></div>
                                            </div>
                                            <div style="padding-left:8px;border-left:2px solid #e5e7eb;margin-bottom:12px;">
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:75%;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:55%;"></div>
                                            </div>
                                            <div style="font-size:7px;font-weight:600;text-transform:uppercase;letter-spacing:2px;color:#9ca3af;margin-bottom:6px;">Educación</div>
                                            <div style="padding-left:8px;border-left:2px solid #e5e7eb;">
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;width:70%;"></div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'ejecutivo')
                                        <div style="font-family:'Inter',sans-serif;min-height:240px;">
                                            <div style="background:#1e3a5f;padding:18px 20px;color:white;">
                                                <div style="font-size:15px;font-weight:800;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:9px;opacity:.75;margin-top:3px;">{{ $jobTitle }}</div>@endif
                                            </div>
                                            <div style="display:flex;background:white;">
                                                <div style="flex:1;padding:14px 16px;">
                                                    <div style="font-size:7px;font-weight:700;color:#1e3a5f;text-transform:uppercase;border-bottom:2px solid #1e3a5f;padding-bottom:2px;margin-bottom:6px;">Resumen</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:85%;margin-bottom:10px;"></div>
                                                    <div style="font-size:7px;font-weight:700;color:#1e3a5f;text-transform:uppercase;border-bottom:2px solid #1e3a5f;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:70%;"></div>
                                                </div>
                                                <div style="width:34%;background:#f1f5f9;padding:14px 12px;">
                                                    <div style="font-size:7px;font-weight:700;color:#1e3a5f;text-transform:uppercase;margin-bottom:6px;">Habilidades</div>
                                                    <div style="height:5px;background:#e2e8f0;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#e2e8f0;border-radius:3px;margin-bottom:3px;width:80%;"></div>
                                                    <div style="height:5px;background:#e2e8f0;border-radius:3px;width:90%;"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'creativo')
                                        <div style="font-family:'Inter',sans-serif;background:white;min-height:240px;">
                                            <div style="height:6px;background:linear-gradient(90deg,#9333ea,#ec4899,#f59e0b);"></div>
                                            <div style="padding:16px 18px;">
                                                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                                                    <div style="width:44px;height:44px;background:linear-gradient(135deg,#9333ea,#ec4899);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:16px;font-weight:800;flex-shrink:0;">{{ strtoupper(substr($name ?: 'U',0,1)) }}</div>
                                                    <div>
                                                        <div style="font-size:13px;font-weight:800;color:#111;">{{ $name ?: 'Tu Nombre' }}</div>
                                                        @if($jobTitle)<div style="font-size:9px;color:#9333ea;font-weight:600;">{{ $jobTitle }}</div>@endif
                                                    </div>
                                                </div>
                                                <div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:10px;">
                                                    <span style="font-size:7px;padding:2px 7px;border-radius:9999px;background:#f3e8ff;color:#9333ea;font-weight:600;">Skill 1</span>
                                                    <span style="font-size:7px;padding:2px 7px;border-radius:9999px;background:#f3e8ff;color:#9333ea;font-weight:600;">Skill 2</span>
                                                    <span style="font-size:7px;padding:2px 7px;border-radius:9999px;background:#f3e8ff;color:#9333ea;font-weight:600;">Skill 3</span>
                                                </div>
                                                <div style="font-size:7px;font-weight:800;color:#9333ea;margin-bottom:6px;">✦ EXPERIENCIA</div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:8px;"></div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'tecnologico')
                                        <div style="font-family:'Inter',sans-serif;background:#0f172a;color:#e2e8f0;min-height:240px;padding:18px;">
                                            <div style="font-size:16px;font-weight:800;color:#fff;">{{ $name ?: 'Tu Nombre' }}</div>
                                            @if($jobTitle)<div style="font-size:9px;color:#22d3ee;font-family:monospace;margin-top:2px;">{{ $jobTitle }}</div>@endif
                                            <div style="height:1px;background:#1e293b;margin:12px 0;"></div>
                                            <div style="display:flex;flex-wrap:wrap;gap:3px;margin-bottom:12px;">
                                                <span style="font-size:7px;padding:2px 6px;border-radius:4px;background:#1e293b;color:#22d3ee;font-family:monospace;">skill_1</span>
                                                <span style="font-size:7px;padding:2px 6px;border-radius:4px;background:#1e293b;color:#22d3ee;font-family:monospace;">skill_2</span>
                                                <span style="font-size:7px;padding:2px 6px;border-radius:4px;background:#1e293b;color:#22d3ee;font-family:monospace;">skill_3</span>
                                            </div>
                                            <div style="font-size:7px;font-weight:700;color:#22d3ee;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">// Experience</div>
                                            <div style="padding-left:8px;border-left:2px solid #22d3ee;margin-bottom:6px;">
                                                <div style="height:6px;background:#1e293b;border-radius:3px;margin-bottom:3px;width:70%;"></div>
                                                <div style="height:5px;background:#1e293b;border-radius:3px;width:50%;"></div>
                                            </div>
                                            <div style="padding-left:8px;border-left:2px solid #334155;">
                                                <div style="height:6px;background:#1e293b;border-radius:3px;margin-bottom:3px;width:65%;"></div>
                                                <div style="height:5px;background:#1e293b;border-radius:3px;width:45%;"></div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'elegante-verde')
                                        <div style="padding:20px 18px;font-family:'Inter',sans-serif;background:white;min-height:240px;">
                                            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;padding-bottom:12px;border-bottom:2px solid #059669;">
                                                <div style="width:38px;height:38px;background:#059669;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:14px;flex-shrink:0;">{{ strtoupper(substr($name ?: 'U',0,1)) }}</div>
                                                <div>
                                                    <div style="font-size:13px;font-weight:800;color:#111;">{{ $name ?: 'Tu Nombre' }}</div>
                                                    @if($jobTitle)<div style="font-size:9px;color:#059669;font-weight:500;">{{ $jobTitle }}</div>@endif
                                                </div>
                                            </div>
                                            <div style="font-size:7px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #d1fae5;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
                                            <div style="padding-left:8px;border-left:3px solid #059669;margin-bottom:6px;">
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:75%;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:55%;"></div>
                                            </div>
                                            <div style="padding-left:8px;border-left:3px solid #a7f3d0;margin-bottom:10px;">
                                                <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:70%;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:50%;"></div>
                                            </div>
                                            <div style="font-size:7px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #d1fae5;padding-bottom:2px;margin-bottom:6px;">Educación</div>
                                            <div style="height:6px;background:#f3f4f6;border-radius:3px;width:70%;"></div>
                                        </div>

                                        @elseif($slug === 'harvard')
                                        <div style="padding:20px 18px;font-family:Georgia,serif;background:white;min-height:240px;">
                                            <div style="text-align:center;border-bottom:2px solid #111827;padding-bottom:12px;margin-bottom:12px;">
                                                <div style="font-size:16px;font-weight:700;color:#111827;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($email)<div style="font-size:8px;color:#374151;margin-top:4px;">{{ $email }}</div>@endif
                                            </div>
                                            <div style="font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#111827;border-bottom:1px solid #111827;padding-bottom:2px;margin-bottom:6px;">Experiencia Profesional</div>
                                            <div style="height:6px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:85%;"></div>
                                            <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:70%;"></div>
                                            <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:10px;"></div>
                                            <div style="font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#111827;border-bottom:1px solid #111827;padding-bottom:2px;margin-bottom:6px;">Educación</div>
                                            <div style="height:6px;background:#f3f4f6;border-radius:3px;width:75%;"></div>
                                        </div>

                                        @elseif($slug === 'corporativo-dorado')
                                        <div style="font-family:'Inter',sans-serif;background:white;min-height:240px;">
                                            <div style="background:#1a1a2e;padding:18px;color:white;">
                                                <div style="font-size:15px;font-weight:800;color:#fff;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:9px;color:#c9a84c;margin-top:3px;font-weight:500;">{{ $jobTitle }}</div>@endif
                                            </div>
                                            <div style="display:flex;">
                                                <div style="flex:1;padding:12px 14px;">
                                                    <div style="font-size:7px;font-weight:700;color:#c9a84c;text-transform:uppercase;border-bottom:2px solid #c9a84c;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:65%;margin-bottom:10px;"></div>
                                                    <div style="font-size:7px;font-weight:700;color:#c9a84c;text-transform:uppercase;border-bottom:2px solid #c9a84c;padding-bottom:2px;margin-bottom:6px;">Educación</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:70%;"></div>
                                                </div>
                                                <div style="width:35%;background:#f9f7f0;padding:12px 10px;border-left:2px solid #c9a84c;">
                                                    <div style="font-size:7px;font-weight:700;color:#c9a84c;margin-bottom:6px;text-transform:uppercase;">Habilidades</div>
                                                    <div style="height:5px;background:#e5e7eb;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#e5e7eb;border-radius:3px;margin-bottom:3px;width:80%;"></div>
                                                    <div style="height:5px;background:#e5e7eb;border-radius:3px;width:90%;"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'diagonal-gradiente')
                                        <div style="font-family:'Inter',sans-serif;min-height:240px;">
                                            <div style="background:#1d4ed8;padding:16px 18px;">
                                                <div style="font-size:14px;font-weight:800;color:#fff;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:9px;color:rgba(255,255,255,.8);margin-top:2px;">{{ $jobTitle }}</div>@endif
                                            </div>
                                            <div style="display:flex;height:3px;"><div style="flex:1;background:#f59e0b;"></div><div style="flex:1;background:#06b6d4;"></div><div style="flex:1;background:#1d4ed8;"></div></div>
                                            <div style="display:flex;min-height:180px;">
                                                <div style="width:32%;background:#f0f9ff;padding:12px 10px;border-right:1px solid #bae6fd;">
                                                    <div style="font-size:7px;font-weight:800;color:#1d4ed8;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;border-bottom:2px solid #bfdbfe;padding-bottom:3px;">Habilidades</div>
                                                    <div style="height:4px;background:#dbeafe;border-radius:9999px;margin-bottom:5px;"><div style="width:75%;height:4px;background:#1d4ed8;border-radius:9999px;"></div></div>
                                                    <div style="height:4px;background:#dbeafe;border-radius:9999px;margin-bottom:5px;"><div style="width:60%;height:4px;background:#1d4ed8;border-radius:9999px;"></div></div>
                                                    <div style="height:4px;background:#dbeafe;border-radius:9999px;"><div style="width:85%;height:4px;background:#1d4ed8;border-radius:9999px;"></div></div>
                                                </div>
                                                <div style="flex:1;padding:12px;">
                                                    <div style="font-size:7px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid #bae6fd;padding-bottom:2px;margin-bottom:6px;">Resumen</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:85%;margin-bottom:10px;"></div>
                                                    <div style="font-size:7px;font-weight:800;color:#0ea5e9;text-transform:uppercase;letter-spacing:1px;border-bottom:2px solid #bae6fd;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:75%;"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'impacto-bold')
                                        <div style="font-family:'Inter',sans-serif;min-height:240px;">
                                            <div style="background:#1c1917;padding:14px 18px;">
                                                <div style="font-size:13px;font-weight:900;color:#fff;text-transform:uppercase;letter-spacing:-.5px;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:8px;color:#f59e0b;font-weight:700;margin-top:3px;letter-spacing:2px;text-transform:uppercase;">{{ $jobTitle }}</div>@endif
                                            </div>
                                            <div style="height:4px;background:#f59e0b;"></div>
                                            <div style="background:#292524;padding:5px 18px;">
                                                <div style="height:5px;background:#404040;border-radius:2px;width:80%;"></div>
                                            </div>
                                            <div style="padding:12px 18px;background:white;">
                                                <div style="font-size:7px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;border-bottom:3px solid #f59e0b;padding-bottom:3px;margin-bottom:7px;">Perfil</div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:10px;"></div>
                                                <div style="font-size:7px;font-weight:900;color:#1c1917;text-transform:uppercase;letter-spacing:2px;border-bottom:3px solid #f59e0b;padding-bottom:3px;margin-bottom:7px;">Experiencia</div>
                                                <div style="padding:7px 10px;border-left:3px solid #f59e0b;background:#fffbeb;">
                                                    <div style="height:6px;background:#e5e7eb;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#e5e7eb;border-radius:3px;width:60%;"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @elseif($slug === 'visual-pro')
                                        <div style="font-family:'Inter',sans-serif;min-height:240px;background:white;">
                                            <div style="padding:14px 18px 8px;">
                                                <div style="font-size:14px;font-weight:800;color:#111827;">{{ $name ?: 'Tu Nombre' }}</div>
                                                @if($jobTitle)<div style="font-size:9px;color:#f97316;font-weight:700;margin-top:2px;">{{ $jobTitle }}</div>@endif
                                                <div style="height:2px;margin-top:8px;background:#f97316;"></div>
                                            </div>
                                            <div style="display:flex;min-height:175px;">
                                                <div style="width:33%;padding:10px;border-right:1px solid #f3f4f6;">
                                                    <div style="font-size:7px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px;">Habilidades</div>
                                                    <div style="margin-bottom:5px;"><div style="font-size:7px;color:#374151;margin-bottom:2px;">Skill 1</div><div style="height:4px;background:#f3f4f6;border-radius:9999px;"><div style="width:83%;height:4px;background:#f97316;border-radius:9999px;"></div></div></div>
                                                    <div style="margin-bottom:5px;"><div style="font-size:7px;color:#374151;margin-bottom:2px;">Skill 2</div><div style="height:4px;background:#f3f4f6;border-radius:9999px;"><div style="width:65%;height:4px;background:#f97316;border-radius:9999px;"></div></div></div>
                                                </div>
                                                <div style="flex:1;padding:10px 12px;">
                                                    <div style="font-size:7px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px;">Experiencia</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;margin-bottom:8px;"></div>
                                                    <div style="font-size:7px;font-weight:800;color:#f97316;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px;">Educación</div>
                                                    <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;width:75%;"></div>
                                                </div>
                                            </div>
                                        </div>

                                        @else
                                        <div style="padding:20px;font-family:'Inter',sans-serif;background:{{ $cv->template->color_primary ?? '#1a56db' }};min-height:240px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;">
                                            <div style="font-size:16px;font-weight:800;color:white;">{{ $name ?: 'Tu Nombre' }}</div>
                                            @if($jobTitle)<div style="font-size:10px;color:rgba(255,255,255,.7);margin-top:4px;">{{ $jobTitle }}</div>@endif
                                        </div>
                                        @endif

                                    </div>
                                </a>

                                {{-- Hover overlay --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent opacity-0 group-hover:opacity-100 transition-all duration-200 flex items-end p-3 pointer-events-none">
                                    <span class="text-white text-xs font-bold">Editar →</span>
                                </div>

                                {{-- Badge estado --}}
                                <div class="absolute top-2 left-2 z-10">
                                    <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold shadow {{ $cv->status === 'completed' ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-white' }}">
                                        {{ $cv->status === 'completed' ? '✓ Listo' : '◌ Borrador' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Footer de la tarjeta --}}
                            <div class="p-3 border-t border-gray-100 flex-1 flex flex-col justify-between">
                                <div class="mb-3">
                                    <p class="font-bold text-gray-900 text-sm truncate leading-snug">{{ $cv->title }}</p>
                                    <p class="text-xs text-gray-400 truncate mt-0.5">
                                        {{ $cv->template->name ?? 'Sin plantilla' }} · {{ $cv->updated_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="flex gap-1.5">
                                    <a href="{{ route('cvs.edit', $cv) }}"
                                       class="flex-1 text-center text-xs bg-gray-900 text-white py-1.5 rounded-lg hover:bg-gray-700 transition font-semibold">
                                        <i class="fas fa-pen text-[9px] mr-1"></i>Editar
                                    </a>
                                    <form method="POST" action="{{ route('cvs.analyze-direct', $cv) }}"
                                          onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='<i class=\'fas fa-circle-notch fa-spin\'></i>';">
                                        @csrf
                                        <button type="submit"
                                                class="text-xs bg-gray-50 text-gray-500 px-2.5 py-1.5 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition border border-gray-100"
                                                title="Analizar con IA">
                                            <i class="fas fa-robot text-[9px]"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('cvs.download', $cv) }}"
                                       class="text-xs bg-gray-50 text-gray-500 px-2.5 py-1.5 rounded-lg hover:bg-green-50 hover:text-green-600 transition border border-gray-100"
                                       title="Descargar PDF">
                                        <i class="fas fa-download text-[9px]"></i>
                                    </a>
                                    <form method="POST" action="{{ route('cvs.destroy', $cv) }}" onsubmit="return confirm('¿Eliminar este CV?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs bg-gray-50 text-gray-500 px-2.5 py-1.5 rounded-lg hover:bg-red-50 hover:text-red-600 transition border border-gray-100"
                                                title="Eliminar">
                                            <i class="fas fa-trash text-[9px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        {{-- Tarjeta: Nuevo CV --}}
                        <a href="{{ route('cvs.create') }}" class="new-cv-tile">
                            <div class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center shadow-sm group-hover:border-blue-300 transition">
                                <i class="fas fa-plus text-gray-400" style="font-size:14px;"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-400">Nuevo CV</p>
                            <p class="text-xs text-gray-300">Elige una plantilla</p>
                        </a>

                    </div>
                    @endif
                </div>

                {{-- ┌───────────────────────────────┐ --}}
                {{-- │   SIDEBAR de acciones (1/3)   │ --}}
                {{-- └───────────────────────────────┘ --}}
                <div class="space-y-4 pt-2">

                    {{-- Plan y límites --}}
                    <div class="panel p-5">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center">
                                <i class="fas fa-crown text-indigo-500"></i>
                            </div>
                            <div>
                                <p class="text-[11px] text-gray-400 leading-none font-medium uppercase tracking-wider">Plan activo</p>
                                <p class="font-black text-gray-900 text-xl leading-tight mt-0.5">{{ $plan ? $plan->name : 'Gratuito' }}</p>
                            </div>
                        </div>

                        @if($plan)
                        <div class="space-y-3">
                            @if($plan->max_cvs != 999)
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500 font-medium">CVs usados</span>
                                    <span class="font-bold text-gray-700">{{ $cvs->count() }}/{{ $plan->max_cvs }}</span>
                                </div>
                                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full transition-all" style="width:{{ min(100, ($cvs->count()/$plan->max_cvs)*100) }}%"></div>
                                </div>
                            </div>
                            @endif
                            @if($plan->max_downloads_per_day != 999)
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500 font-medium">Descargas hoy</span>
                                    <span class="font-bold text-gray-700">{{ $downloadsToday }}/{{ $plan->max_downloads_per_day }}</span>
                                </div>
                                <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full transition-all" style="width:{{ min(100, ($downloadsToday/$plan->max_downloads_per_day)*100) }}%"></div>
                                </div>
                            </div>
                            @endif
                            @if(isset($plan->max_analyses_per_day) && $plan->max_analyses_per_day != 999)
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500 font-medium">Análisis IA</span>
                                    <span class="font-bold text-gray-700">{{ $analyses->count() }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        <a href="{{ route('plans.index') }}"
                           class="mt-5 flex items-center justify-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 py-2.5 rounded-xl transition">
                            Ver todos los planes
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    {{-- Acción: Analizar --}}
                    <a href="{{ route('analysis.create') }}" class="sidebar-link group hover:border-orange-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-400 rounded-xl flex items-center justify-center flex-shrink-0 shadow shadow-orange-200/60">
                            <i class="fas fa-robot text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm leading-none">Analizar con IA</p>
                            <p class="text-xs text-gray-400 mt-1">Sube tu PDF y obtén feedback</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-300 text-xs flex-shrink-0 group-hover:text-orange-400 transition-colors"></i>
                    </a>

                    {{-- Acción: Mejorar Plan --}}
                    <a href="{{ route('plans.index') }}" class="sidebar-link group hover:border-violet-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow shadow-violet-200/60">
                            <i class="fas fa-rocket text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm leading-none">Mejorar Plan</p>
                            <p class="text-xs text-gray-400 mt-1">Desbloquea más funciones</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-300 text-xs flex-shrink-0 group-hover:text-violet-400 transition-colors"></i>
                    </a>

                    {{-- Acción: Crear CV --}}
                    <a href="{{ route('cvs.create') }}" class="sidebar-link group hover:border-blue-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl flex items-center justify-center flex-shrink-0 shadow shadow-blue-200/60">
                            <i class="fas fa-plus text-white text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm leading-none">Crear Nuevo CV</p>
                            <p class="text-xs text-gray-400 mt-1">Elige una plantilla y comienza</p>
                        </div>
                        <i class="fas fa-arrow-right text-gray-300 text-xs flex-shrink-0 group-hover:text-blue-400 transition-colors"></i>
                    </a>

                    {{-- Consejo del día --}}
                    @if($cvs->count() > 0)
                    <div class="panel bg-gray-950 border-gray-800 p-5" style="background:#0f172a;">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-6 h-6 bg-yellow-400/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-lightbulb text-yellow-400" style="font-size:10px;"></i>
                            </div>
                            <p class="text-[10px] font-bold text-gray-600 uppercase tracking-widest">Consejo del día</p>
                        </div>
                        @php
                            $tips = [
                                'Usa verbos de acción: "Lideré", "Desarrollé", "Optimicé".',
                                'Personaliza tu CV para cada oferta de trabajo.',
                                'Incluye métricas: "Aumenté ventas un 30%".',
                                'Máximo 2 páginas — los reclutadores dedican 6 segundos.',
                                'Usa el análisis con IA para detectar debilidades en tu CV.',
                            ];
                        @endphp
                        <p class="text-gray-300 text-sm leading-relaxed">{{ $tips[array_rand($tips)] }}</p>
                    </div>
                    @endif

                </div>{{-- /sidebar --}}

            </div>{{-- /grid --}}
        </div>
    </div>

</div>
@endsection
