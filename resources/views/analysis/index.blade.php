@extends('layouts.app')
@section('title', 'Análisis de CV')

@push('styles')
<style>
    .dot-bg-an {
        background-color:#f1f5f9;
        background-image:radial-gradient(circle at 1px 1px,#cbd5e1 1px,transparent 0);
        background-size:24px 24px;
    }
    .hero-an {
        background:linear-gradient(135deg,#0f172a 0%,#1e1b4b 55%,#1e3a8a 100%);
        position:relative;
        overflow:hidden;
    }
    .hero-an::before {
        content:'';position:absolute;top:-100px;right:-100px;
        width:400px;height:400px;
        background:radial-gradient(circle,rgba(251,146,60,.18) 0%,transparent 65%);
        pointer-events:none;
    }
    .hero-an::after {
        content:'';position:absolute;bottom:-60px;left:5%;
        width:280px;height:280px;
        background:radial-gradient(circle,rgba(99,102,241,.18) 0%,transparent 65%);
        pointer-events:none;
    }
    .analysis-card {
        border-radius:18px;
        overflow:hidden;
        border:1px solid #e2e8f0;
        background:white;
        box-shadow:0 1px 4px rgba(0,0,0,.05);
        transition:all .25s cubic-bezier(.4,0,.2,1);
    }
    .analysis-card:hover {
        transform:translateY(-4px);
        box-shadow:0 18px 45px rgba(0,0,0,.12);
        border-color:#fed7aa;
    }
    .new-an-tile {
        border-radius:18px;
        border:2px dashed #cbd5e1;
        background:transparent;
        transition:all .2s ease;
        min-height:280px;
        display:flex;flex-direction:column;
        align-items:center;justify-content:center;gap:8px;
        text-decoration:none;padding:1rem 1.5rem;
    }
    .new-an-tile:hover {
        border-color:#fb923c;
        background:rgba(255,247,237,.6);
    }
</style>
@endpush

@section('content')
<div class="min-h-screen">

    {{-- ═══════ HERO ═══════ --}}
    <div class="hero-an px-4 sm:px-6 lg:px-8 py-10 pb-14">
        <div class="max-w-7xl mx-auto relative z-10">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5 mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl flex items-center justify-center shadow-xl shadow-orange-900/40">
                        <i class="fas fa-robot text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="text-orange-300 text-xs font-medium mb-1">🤖 Inteligencia artificial</p>
                        <h1 class="text-3xl font-black text-white leading-none tracking-tight">Análisis con IA</h1>
                        <p class="text-indigo-400 text-xs mt-1.5">Historial de análisis realizados por inteligencia artificial</p>
                    </div>
                </div>
                <a href="{{ route('analysis.create') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-400 hover:to-amber-400 text-white px-5 py-2.5 rounded-xl font-bold transition text-sm shadow-lg shadow-orange-900/40 whitespace-nowrap">
                    <i class="fas fa-upload text-xs"></i> Nuevo Análisis
                </a>
            </div>

            {{-- Aviso para plan gratuito --}}
            @if(!$hasSubscription && !$analyses->isEmpty())
            <div class="bg-amber-400/15 border border-amber-400/30 backdrop-blur rounded-2xl px-4 py-3 flex items-center gap-3 mb-8">
                <div class="w-8 h-8 bg-amber-400/20 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clock text-amber-300 text-sm"></i>
                </div>
                <p class="text-amber-100 text-sm flex-1">
                    Los análisis del plan gratuito se eliminan a las 24 horas.
                    <a href="{{ route('plans.index') }}" class="underline font-bold text-white hover:text-amber-200">Mejora tu plan</a>
                </p>
            </div>
            @endif

            @if(!$analyses->isEmpty())
            @php
                $completed = $analyses->where('status', 'completed');
                $avgScore = $completed->count() ? round($completed->avg('score')) : null;
                $best = $completed->count() ? $completed->max('score') : null;
            @endphp

            {{-- Stats inline --}}
            <div class="flex flex-wrap items-center gap-6 sm:gap-10 pt-7 border-t border-white/10">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-white leading-none">{{ $analyses->total() }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Total</p>
                </div>
                <div class="hidden sm:block w-px h-9 bg-white/10"></div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-emerald-400 leading-none">{{ $completed->count() }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Completados</p>
                </div>
                <div class="hidden sm:block w-px h-9 bg-white/10"></div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-orange-400 leading-none">{{ $avgScore ?? '—' }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Puntaje promedio</p>
                </div>
                <div class="hidden sm:block w-px h-9 bg-white/10"></div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-yellow-300 leading-none">{{ $best ?? '—' }}</span>
                    <p class="text-indigo-200 text-xs font-semibold">Mejor puntaje</p>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- ═══════ CONTENIDO ═══════ --}}
    <div class="dot-bg-an pb-14 relative -mt-8" style="border-radius: 32px 32px 0 0; box-shadow: 0 -8px 24px -8px rgba(15,23,42,.4);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">

            @if($analyses->isEmpty())
                {{-- Empty state --}}
                <div class="bg-white rounded-3xl border border-gray-200 shadow-sm text-center py-20 px-6">
                    <div class="relative mx-auto w-28 h-28 mb-6">
                        <div class="absolute inset-0 bg-orange-100 rounded-3xl animate-pulse opacity-50"></div>
                        <div class="relative w-28 h-28 bg-gradient-to-br from-orange-500 to-amber-500 rounded-3xl flex items-center justify-center shadow-xl shadow-orange-200/60">
                            <i class="fas fa-chart-bar text-white text-4xl"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">No has analizado ningún CV todavía</h3>
                    <p class="text-gray-500 mb-8 max-w-md mx-auto text-sm leading-relaxed">
                        Sube un PDF de tu CV y nuestra IA te dará un puntaje detallado, feedback personalizado y sugerencias concretas de mejora.
                    </p>
                    <a href="{{ route('analysis.create') }}"
                       class="inline-flex items-center gap-2.5 bg-gray-900 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-gray-800 transition shadow-lg">
                        <i class="fas fa-robot text-orange-400"></i> Analizar mi primer CV
                    </a>
                    <div class="mt-10 grid grid-cols-3 gap-6 max-w-sm mx-auto">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-brain text-orange-500"></i>
                            </div>
                            <p class="text-xs text-gray-400 font-semibold">IA avanzada</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-chart-line text-emerald-500"></i>
                            </div>
                            <p class="text-xs text-gray-400 font-semibold">Puntaje 0-100</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-lightbulb text-amber-500"></i>
                            </div>
                            <p class="text-xs text-gray-400 font-semibold">Sugerencias</p>
                        </div>
                    </div>
                </div>

            @else

                {{-- Grid de análisis --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($analyses as $analysis)
                    @php
                        $score = $analysis->score;
                        if ($analysis->status === 'completed' && $score !== null) {
                            if ($score >= 80)      { $scoreLabel = 'Excelente'; $scoreGrad = 'from-emerald-500 to-green-600';   $scoreHex = '#10b981'; $labelBg = 'bg-emerald-100'; $labelText = 'text-emerald-700'; $ringColor = '#10b981'; }
                            elseif ($score >= 60)  { $scoreLabel = 'Bueno';     $scoreGrad = 'from-yellow-400 to-amber-500';    $scoreHex = '#eab308'; $labelBg = 'bg-yellow-100';  $labelText = 'text-yellow-700';  $ringColor = '#eab308'; }
                            elseif ($score >= 40)  { $scoreLabel = 'Mejorable'; $scoreGrad = 'from-orange-500 to-red-500';      $scoreHex = '#f97316'; $labelBg = 'bg-orange-100';  $labelText = 'text-orange-700';  $ringColor = '#f97316'; }
                            else                   { $scoreLabel = 'Crítico';   $scoreGrad = 'from-red-500 to-red-700';         $scoreHex = '#ef4444'; $labelBg = 'bg-red-100';     $labelText = 'text-red-700';     $ringColor = '#ef4444'; }
                        } else {
                            $scoreLabel = ''; $scoreGrad = 'from-gray-300 to-gray-400'; $scoreHex = '#9ca3af'; $labelBg = ''; $labelText = ''; $ringColor = '#9ca3af';
                        }
                        $firstFeedback = is_array($analysis->feedback) && count($analysis->feedback) ? $analysis->feedback[0] : null;
                        $suggCount = is_array($analysis->suggestions) ? count($analysis->suggestions) : 0;
                        $feedCount = is_array($analysis->feedback) ? count($analysis->feedback) : 0;
                    @endphp

                    <div class="analysis-card group flex flex-col">

                        {{-- ════ Top: score + info ════ --}}
                        <div class="p-5 flex items-start gap-4">

                            {{-- Score circular --}}
                            <div class="flex-shrink-0 relative" style="width:72px;height:72px;">
                                @if($analysis->status === 'completed' && $score !== null)
                                    <svg viewBox="0 0 36 36" style="width:72px;height:72px;transform:rotate(-90deg);">
                                        <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="3"/>
                                        <circle cx="18" cy="18" r="15.9" fill="none" stroke="{{ $ringColor }}" stroke-width="3"
                                                stroke-dasharray="{{ $score }},100" stroke-linecap="round"
                                                style="transition:stroke-dasharray 1s ease;"/>
                                    </svg>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <span class="text-xl font-black" style="color:{{ $scoreHex }}">{{ $score }}</span>
                                    </div>
                                @elseif($analysis->status === 'failed')
                                    <div class="w-[72px] h-[72px] bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-times text-red-500 text-2xl"></i>
                                    </div>
                                @else
                                    <div class="w-[72px] h-[72px] bg-amber-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-spinner fa-spin text-amber-500 text-2xl"></i>
                                    </div>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 truncate text-sm group-hover:text-orange-700 transition leading-tight mb-1.5">
                                    {{ $analysis->original_filename }}
                                </h3>

                                @if($scoreLabel)
                                    <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide {{ $labelBg }} {{ $labelText }} mb-2">
                                        {{ $scoreLabel }}
                                    </span>
                                @endif

                                <div class="flex flex-wrap items-center gap-2 text-[11px] text-gray-400">
                                    <span class="flex items-center gap-1">
                                        <i class="fas fa-clock text-[9px]"></i>
                                        {{ $analysis->created_at->diffForHumans() }}
                                    </span>
                                    @if($analysis->status === 'completed')
                                        @if($feedCount > 0)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-comment-alt text-[9px]"></i>
                                            {{ $feedCount }}
                                        </span>
                                        @endif
                                        @if($suggCount > 0)
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-lightbulb text-[9px] text-amber-400"></i>
                                            {{ $suggCount }}
                                        </span>
                                        @endif
                                    @endif
                                </div>

                                {{-- Expiración --}}
                                @if(!$hasSubscription)
                                    @php
                                        $expiresAt = $analysis->created_at->addHours(24);
                                        $remaining = now()->diff($expiresAt);
                                        $expiringSoon = $expiresAt->diffInHours(now()) < 6;
                                    @endphp
                                    @if($expiresAt->isFuture())
                                        <p class="text-[11px] {{ $expiringSoon ? 'text-red-500' : 'text-orange-400' }} flex items-center gap-1 mt-1.5 font-semibold">
                                            <i class="fas fa-hourglass-half text-[9px]"></i>
                                            Expira en {{ $remaining->h }}h {{ $remaining->i }}m
                                        </p>
                                    @endif
                                @endif
                            </div>

                            {{-- Badge estado --}}
                            <span class="flex-shrink-0 text-[10px] px-2.5 py-1 rounded-full font-bold whitespace-nowrap
                                {{ $analysis->status === 'completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' :
                                   ($analysis->status === 'failed'   ? 'bg-red-50 text-red-700 ring-1 ring-red-200' :
                                                                       'bg-amber-50 text-amber-700 ring-1 ring-amber-200') }}">
                                {{ $analysis->status === 'completed' ? '✓ OK' : ($analysis->status === 'failed' ? '✗ Error' : '◌ Pend.') }}
                            </span>
                        </div>

                        {{-- Feedback preview --}}
                        @if($firstFeedback && $analysis->status === 'completed')
                        <div class="mx-5 mb-4 bg-gray-50 rounded-xl px-3.5 py-2.5 border-l-4" style="border-left-color:{{ $scoreHex }}">
                            <p class="text-xs text-gray-600 leading-relaxed line-clamp-2">
                                <i class="fas fa-quote-left text-gray-300 mr-1 text-[10px]"></i>{{ $firstFeedback }}
                            </p>
                        </div>
                        @elseif($analysis->status === 'failed')
                        <div class="mx-5 mb-4 bg-red-50 rounded-xl px-3.5 py-2.5 border-l-4 border-red-300">
                            <p class="text-xs text-red-600 leading-relaxed">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                {{ is_array($analysis->feedback) && count($analysis->feedback) ? $analysis->feedback[0] : 'Error al procesar el análisis.' }}
                            </p>
                        </div>
                        @elseif($analysis->status === 'pending')
                        <div class="mx-5 mb-4 bg-amber-50 rounded-xl px-3.5 py-2.5">
                            <p class="text-xs text-amber-600">
                                <i class="fas fa-spinner fa-spin mr-1"></i> Procesando análisis con IA...
                            </p>
                        </div>
                        @endif

                        {{-- Barra de puntaje --}}
                        @if($analysis->status === 'completed' && $score !== null)
                        <div class="mx-5 mb-4">
                            <div class="flex justify-between text-[10px] mb-1.5">
                                <span class="text-gray-400 font-semibold uppercase tracking-wide">Puntaje</span>
                                <span class="font-black" style="color:{{ $scoreHex }}">{{ $score }}/100</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-700 bg-gradient-to-r {{ $scoreGrad }}"
                                     style="width:{{ $score }}%"></div>
                            </div>
                        </div>
                        @endif

                        {{-- Acciones footer --}}
                        <div class="mt-auto px-5 pb-5 flex items-center gap-2">
                            @if($analysis->status === 'completed')
                                <a href="{{ route('analysis.show', $analysis) }}"
                                   class="flex-1 text-center text-sm font-bold text-white py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-400 hover:to-amber-400 transition shadow shadow-orange-200/60">
                                    <i class="fas fa-chart-bar mr-1.5 text-xs"></i> Ver análisis
                                </a>
                            @elseif($analysis->status === 'failed')
                                <a href="{{ route('analysis.show', $analysis) }}"
                                   class="flex-1 text-center text-sm font-semibold text-gray-600 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 transition">
                                    <i class="fas fa-eye mr-1.5 text-xs"></i> Ver detalle
                                </a>
                            @else
                                <span class="flex-1 text-center text-sm font-semibold text-amber-600 py-2.5 rounded-xl bg-amber-50">
                                    <i class="fas fa-spinner fa-spin mr-1.5 text-xs"></i> Procesando...
                                </span>
                            @endif

                            <form method="POST" action="{{ route('analysis.destroy', $analysis) }}"
                                  onsubmit="return confirm('¿Eliminar este análisis? No se puede deshacer.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="w-10 h-10 flex items-center justify-center rounded-xl text-gray-400 hover:text-red-600 hover:bg-red-50 transition border border-gray-100"
                                        title="Eliminar análisis">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach

                    {{-- Tarjeta: Nuevo análisis --}}
                    <a href="{{ route('analysis.create') }}" class="new-an-tile">
                        <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200/60">
                            <i class="fas fa-upload text-white text-xl"></i>
                        </div>
                        <p class="text-sm font-bold text-gray-700 mt-2">Nuevo Análisis</p>
                        <p class="text-xs text-gray-400">Sube un PDF de tu CV</p>
                    </a>
                </div>

                {{-- Paginación --}}
                @if($analyses->hasPages())
                <div class="mt-8">
                    {{ $analyses->links() }}
                </div>
                @endif
            @endif

        </div>
    </div>
</div>
@endsection
