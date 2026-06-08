@extends('layouts.app')
@section('title', 'Mis CVs')

@push('styles')
<style>
    .dot-bg-cvs {
        background-color: #f1f5f9;
        background-image: radial-gradient(circle at 1px 1px, #cbd5e1 1px, transparent 0);
        background-size: 24px 24px;
    }
    .hero-cvs {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #1e3a8a 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-cvs::before {
        content:'';position:absolute;top:-100px;right:-100px;
        width:400px;height:400px;
        background:radial-gradient(circle,rgba(99,102,241,.25) 0%,transparent 65%);
        pointer-events:none;
    }
    .hero-cvs::after {
        content:'';position:absolute;bottom:-60px;left:5%;
        width:280px;height:280px;
        background:radial-gradient(circle,rgba(59,130,246,.18) 0%,transparent 65%);
        pointer-events:none;
    }
    .cv-card-mod {
        border-radius:18px;
        overflow:hidden;
        border:1px solid #e2e8f0;
        background:white;
        box-shadow:0 1px 4px rgba(0,0,0,.05);
        transition:all .25s cubic-bezier(.4,0,.2,1);
    }
    .cv-card-mod:hover {
        transform:translateY(-5px);
        box-shadow:0 18px 45px rgba(0,0,0,.13);
        border-color:#bfdbfe;
    }
    .filter-chip {
        display:inline-flex;
        align-items:center;
        gap:6px;
        padding:8px 14px;
        border-radius:9999px;
        background:white;
        border:1px solid #e2e8f0;
        font-size:12px;
        font-weight:600;
        color:#475569;
        transition:all .2s ease;
    }
    .filter-chip:hover {
        border-color:#93c5fd;
        background:#eff6ff;
        color:#1d4ed8;
    }
    .new-cv-tile {
        border-radius:18px;
        border:2px dashed #cbd5e1;
        background:transparent;
        transition:all .2s ease;
        min-height:380px;
        display:flex;flex-direction:column;
        align-items:center;justify-content:center;gap:8px;
        text-decoration:none;
    }
    .new-cv-tile:hover {
        border-color:#93c5fd;
        background:rgba(239,246,255,.5);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen">

    {{-- ═══════ HERO ═══════ --}}
    <div class="hero-cvs px-4 sm:px-6 lg:px-8 py-10 pb-14">
        <div class="max-w-7xl mx-auto relative z-10">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 mb-10">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-white/10 backdrop-blur border border-white/15 rounded-2xl flex items-center justify-center shadow-xl">
                        <i class="fas fa-folder-open text-blue-300 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-indigo-300 text-xs font-medium mb-1">📁 Tu biblioteca</p>
                        <h1 class="text-3xl font-black text-white leading-none tracking-tight">Mis CVs</h1>
                        <p class="text-indigo-400 text-xs mt-1.5">Gestiona, edita y descarga todos tus currículums</p>
                    </div>
                </div>
                <a href="{{ route('cvs.create') }}"
                   class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-400 active:bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold transition text-sm shadow-lg shadow-blue-900/40">
                    <i class="fas fa-plus text-xs"></i> Crear Nuevo CV
                </a>
            </div>

            @if(!$cvs->isEmpty())
            {{-- Stats como tira --}}
            <div class="flex flex-wrap items-center gap-6 sm:gap-10 pt-7 border-t border-white/10">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-white leading-none">{{ $cvs->count() }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Total</p>
                </div>
                <div class="hidden sm:block w-px h-9 bg-white/10"></div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-emerald-400 leading-none">{{ $cvs->where('status', 'completed')->count() }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Completos</p>
                </div>
                <div class="hidden sm:block w-px h-9 bg-white/10"></div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-amber-400 leading-none">{{ $cvs->where('status', '!=', 'completed')->count() }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Borradores</p>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- ═══════ CONTENIDO PRINCIPAL ═══════ --}}
    <div class="dot-bg-cvs pb-14 relative -mt-8" style="border-radius: 32px 32px 0 0; box-shadow: 0 -8px 24px -8px rgba(15,23,42,.4);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">

            @if($cvs->isEmpty())
                {{-- Empty state --}}
                <div class="bg-white rounded-3xl border border-gray-200 shadow-sm text-center py-20 px-6">
                    <div class="relative mx-auto w-28 h-28 mb-6">
                        <div class="absolute inset-0 bg-blue-100 rounded-3xl animate-pulse opacity-50"></div>
                        <div class="relative w-28 h-28 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center shadow-xl shadow-blue-200/60">
                            <i class="fas fa-file-alt text-white text-4xl"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">No tienes CVs todavía</h3>
                    <p class="text-gray-500 mb-8 max-w-md mx-auto text-sm leading-relaxed">
                        Crea tu primer currículum profesional con la ayuda de IA. Elige entre plantillas y personaliza cada detalle.
                    </p>
                    <a href="{{ route('cvs.create') }}"
                       class="inline-flex items-center gap-2.5 bg-gray-900 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-gray-800 transition shadow-lg">
                        <i class="fas fa-magic text-yellow-400"></i> Crear mi primer CV
                    </a>
                    <div class="mt-10 flex items-center justify-center gap-8 text-xs text-gray-400">
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-clock text-blue-400"></i> 5 minutos
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-robot text-violet-400"></i> Asistente IA
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-file-pdf text-red-400"></i> Exportar PDF
                        </span>
                    </div>
                </div>
            @else

                {{-- Filtros tipo chips --}}
                <div class="flex flex-wrap items-center gap-2 mb-6">
                    <span class="text-xs text-gray-500 font-semibold mr-1">Filtros:</span>
                    <span class="filter-chip" style="border-color:#bfdbfe;background:#eff6ff;color:#1d4ed8;">
                        <i class="fas fa-th text-[10px]"></i> Todos ({{ $cvs->count() }})
                    </span>
                    <span class="filter-chip">
                        <i class="fas fa-check-circle text-emerald-500 text-[10px]"></i>
                        Completos ({{ $cvs->where('status', 'completed')->count() }})
                    </span>
                    <span class="filter-chip">
                        <i class="fas fa-edit text-amber-500 text-[10px]"></i>
                        Borradores ({{ $cvs->where('status', '!=', 'completed')->count() }})
                    </span>
                </div>

                {{-- Grid de CVs --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                    @foreach($cvs as $cv)
                    @php
                        $slug     = $cv->template->slug ?? '';
                        $name     = $cv->personal_info['full_name'] ?? '';
                        $jobTitle = $cv->personal_info['title'] ?? '';
                        $email    = $cv->personal_info['email'] ?? '';
                        $expCount = $cv->experiences_count ?? 0;
                        $eduCount = $cv->educations_count ?? 0;
                        $sklCount = $cv->skills_count ?? 0;
                        $filled = 0;
                        if ($name) $filled++;
                        if ($jobTitle) $filled++;
                        if ($email) $filled++;
                        if ($expCount > 0) $filled++;
                        if ($eduCount > 0) $filled++;
                        if ($sklCount > 0) $filled++;
                        $completionPct = round(($filled / 6) * 100);
                    @endphp

                    <div class="cv-card-mod group relative flex flex-col">

                        {{-- ════ Preview ════ --}}
                        <div class="relative overflow-hidden flex-shrink-0 cursor-pointer" style="height:240px;">
                            <a href="{{ route('cvs.edit', $cv) }}" class="block w-full h-full">
                                <div style="pointer-events:none;overflow:hidden;height:240px;">

                                    @if($slug === 'profesional-clasico')
                                    <div style="padding:20px 22px;font-family:'Inter',sans-serif;background:white;min-height:240px;">
                                        <div style="text-align:center;border-bottom:3px solid #1a56db;padding-bottom:10px;margin-bottom:12px;">
                                            <div style="font-size:16px;font-weight:800;color:#111827;">{{ $name ?: 'Tu Nombre' }}</div>
                                            @if($jobTitle)<div style="font-size:10px;font-weight:500;color:#1a56db;margin-top:2px;">{{ $jobTitle }}</div>@endif
                                            @if($email)<div style="font-size:8px;color:#9ca3af;margin-top:4px;">{{ $email }}</div>@endif
                                        </div>
                                        <div style="margin-bottom:10px;">
                                            <div style="font-size:7px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#1a56db;border-bottom:1px solid #e5e7eb;padding-bottom:2px;margin-bottom:5px;">Experiencia</div>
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
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;"></div>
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
                                        </div>
                                        <div style="font-size:7px;font-weight:700;color:#22d3ee;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">// Experience</div>
                                        <div style="padding-left:8px;border-left:2px solid #22d3ee;margin-bottom:6px;">
                                            <div style="height:6px;background:#1e293b;border-radius:3px;margin-bottom:3px;width:70%;"></div>
                                            <div style="height:5px;background:#1e293b;border-radius:3px;width:50%;"></div>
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
                                    </div>

                                    @elseif($slug === 'harvard')
                                    <div style="padding:20px 18px;font-family:Georgia,serif;background:white;min-height:240px;">
                                        <div style="text-align:center;border-bottom:2px solid #111827;padding-bottom:12px;margin-bottom:12px;">
                                            <div style="font-size:16px;font-weight:700;color:#111827;">{{ $name ?: 'Tu Nombre' }}</div>
                                            @if($email)<div style="font-size:8px;color:#374151;margin-top:4px;">{{ $email }}</div>@endif
                                        </div>
                                        <div style="font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#111827;border-bottom:1px solid #111827;padding-bottom:2px;margin-bottom:6px;">Experiencia</div>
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
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;"></div>
                                            </div>
                                            <div style="width:35%;background:#f9f7f0;padding:12px 10px;border-left:2px solid #c9a84c;">
                                                <div style="font-size:7px;font-weight:700;color:#c9a84c;margin-bottom:6px;text-transform:uppercase;">Habilidades</div>
                                                <div style="height:5px;background:#e5e7eb;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:#e5e7eb;border-radius:3px;margin-bottom:3px;width:80%;"></div>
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
                                                <div style="font-size:7px;font-weight:800;color:#1d4ed8;text-transform:uppercase;margin-bottom:6px;border-bottom:2px solid #bfdbfe;padding-bottom:3px;">Skills</div>
                                                <div style="height:4px;background:#dbeafe;border-radius:9999px;margin-bottom:5px;"><div style="width:75%;height:4px;background:#1d4ed8;border-radius:9999px;"></div></div>
                                                <div style="height:4px;background:#dbeafe;border-radius:9999px;margin-bottom:5px;"><div style="width:60%;height:4px;background:#1d4ed8;border-radius:9999px;"></div></div>
                                            </div>
                                            <div style="flex:1;padding:12px;">
                                                <div style="font-size:7px;font-weight:800;color:#0ea5e9;text-transform:uppercase;border-bottom:2px solid #bae6fd;padding-bottom:2px;margin-bottom:6px;">Resumen</div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:85%;"></div>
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
                                                <div style="font-size:7px;font-weight:800;color:#f97316;text-transform:uppercase;margin-bottom:8px;">Skills</div>
                                                <div style="margin-bottom:5px;"><div style="font-size:7px;color:#374151;margin-bottom:2px;">Skill 1</div><div style="height:4px;background:#f3f4f6;border-radius:9999px;"><div style="width:83%;height:4px;background:#f97316;border-radius:9999px;"></div></div></div>
                                                <div><div style="font-size:7px;color:#374151;margin-bottom:2px;">Skill 2</div><div style="height:4px;background:#f3f4f6;border-radius:9999px;"><div style="width:65%;height:4px;background:#f97316;border-radius:9999px;"></div></div></div>
                                            </div>
                                            <div style="flex:1;padding:10px 12px;">
                                                <div style="font-size:7px;font-weight:800;color:#f97316;text-transform:uppercase;margin-bottom:6px;">Experiencia</div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;margin-bottom:3px;"></div>
                                                <div style="height:5px;background:#f3f4f6;border-radius:3px;width:80%;"></div>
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

                            {{-- Hover overlay con acciones rápidas --}}
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-200 flex items-center justify-center gap-2.5 opacity-0 group-hover:opacity-100">
                                <a href="{{ route('cvs.preview', $cv) }}"
                                   class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition pointer-events-auto"
                                   title="Vista previa">
                                    <i class="fas fa-eye text-gray-700 text-sm"></i>
                                </a>
                                <a href="{{ route('cvs.edit', $cv) }}"
                                   class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center shadow-xl hover:scale-110 hover:bg-blue-700 transition pointer-events-auto"
                                   title="Editar">
                                    <i class="fas fa-pen text-white text-sm"></i>
                                </a>
                                <a href="{{ route('cvs.download', $cv) }}"
                                   class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center shadow-xl hover:scale-110 hover:bg-emerald-600 transition pointer-events-auto"
                                   title="Descargar PDF">
                                    <i class="fas fa-download text-white text-sm"></i>
                                </a>
                            </div>

                            {{-- Badge estado --}}
                            <div class="absolute top-2.5 left-2.5 z-10">
                                <span class="text-[10px] px-2.5 py-1 rounded-full font-bold shadow {{ $cv->status === 'completed' ? 'bg-emerald-500 text-white' : 'bg-amber-400 text-white' }}">
                                    {{ $cv->status === 'completed' ? '✓ Completo' : '◌ Borrador' }}
                                </span>
                            </div>
                        </div>

                        {{-- ════ Footer card ════ --}}
                        <div class="p-4 border-t border-gray-100 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm truncate leading-snug">{{ $cv->title }}</h3>
                                <p class="text-xs text-gray-400 mb-3 flex items-center gap-1 truncate mt-0.5">
                                    <i class="fas fa-palette text-[9px] flex-shrink-0"></i>
                                    <span class="truncate">{{ $cv->template->name ?? 'Sin plantilla' }}</span>
                                    <span class="text-gray-300 flex-shrink-0">·</span>
                                    <span class="flex-shrink-0">{{ $cv->updated_at->diffForHumans() }}</span>
                                </p>

                                {{-- Barra completitud --}}
                                <div class="mb-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide">Completitud</span>
                                        <span class="text-[11px] font-black {{ $completionPct >= 80 ? 'text-emerald-600' : ($completionPct >= 50 ? 'text-amber-500' : 'text-red-500') }}">{{ $completionPct }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                                        <div class="h-1.5 rounded-full transition-all duration-500 {{ $completionPct >= 80 ? 'bg-emerald-500' : ($completionPct >= 50 ? 'bg-amber-400' : 'bg-red-400') }}" style="width:{{ $completionPct }}%"></div>
                                    </div>
                                </div>

                                {{-- Contadores secciones --}}
                                <div class="flex items-center gap-3 mb-3 text-[10px] text-gray-500">
                                    <span class="flex items-center gap-1" title="Experiencias">
                                        <i class="fas fa-briefcase text-blue-400"></i> {{ $expCount }}
                                    </span>
                                    <span class="flex items-center gap-1" title="Educación">
                                        <i class="fas fa-graduation-cap text-violet-400"></i> {{ $eduCount }}
                                    </span>
                                    <span class="flex items-center gap-1" title="Habilidades">
                                        <i class="fas fa-tools text-amber-400"></i> {{ $sklCount }}
                                    </span>
                                </div>
                            </div>

                            {{-- Acciones --}}
                            <div class="flex gap-1.5">
                                <a href="{{ route('cvs.edit', $cv) }}"
                                   class="flex-1 text-center text-xs bg-gray-900 text-white px-2 py-2 rounded-lg hover:bg-gray-700 transition font-bold">
                                    <i class="fas fa-pen mr-1 text-[9px]"></i> Editar
                                </a>
                                <a href="{{ route('cvs.preview', $cv) }}"
                                   class="text-xs bg-gray-50 text-gray-500 px-2.5 py-2 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition border border-gray-100"
                                   title="Vista previa">
                                    <i class="fas fa-eye text-[9px]"></i>
                                </a>
                                <form method="POST" action="{{ route('cvs.analyze-direct', $cv) }}"
                                      onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').innerHTML='<i class=\'fas fa-circle-notch fa-spin text-[9px]\'></i>';">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs bg-gray-50 text-gray-500 px-2.5 py-2 rounded-lg hover:bg-orange-50 hover:text-orange-600 transition border border-gray-100"
                                            title="Analizar con IA">
                                        <i class="fas fa-robot text-[9px]"></i>
                                    </button>
                                </form>
                                <a href="{{ route('cvs.download', $cv) }}"
                                   class="text-xs bg-gray-50 text-gray-500 px-2.5 py-2 rounded-lg hover:bg-emerald-50 hover:text-emerald-600 transition border border-gray-100"
                                   title="Descargar PDF">
                                    <i class="fas fa-download text-[9px]"></i>
                                </a>
                                <form method="POST" action="{{ route('cvs.destroy', $cv) }}" onsubmit="return confirm('¿Eliminar este CV?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs bg-gray-50 text-gray-500 px-2.5 py-2 rounded-lg hover:bg-red-50 hover:text-red-600 transition border border-gray-100" title="Eliminar">
                                        <i class="fas fa-trash text-[9px]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- Tarjeta: Crear nuevo CV --}}
                    <a href="{{ route('cvs.create') }}" class="new-cv-tile">
                        <div class="w-12 h-12 bg-white border border-gray-200 rounded-2xl flex items-center justify-center shadow-sm">
                            <i class="fas fa-plus text-gray-400 text-lg"></i>
                        </div>
                        <p class="text-sm font-bold text-gray-400">Nuevo CV</p>
                        <p class="text-xs text-gray-300">Elige una plantilla</p>
                    </a>

                </div>
            @endif
        </div>
    </div>
</div>
@endsection
