@extends('layouts.app')
@section('title', 'Resultado del Análisis')

@section('content')
@php
    $ad = $analysis->analysis_data ?? null;
    $score = $analysis->score ?? 0;
    $atsScore = $ad['ats_score'] ?? null;

    $scoreColor = $score >= 80 ? '#22c55e' : ($score >= 60 ? '#eab308' : ($score >= 40 ? '#f97316' : '#ef4444'));
    $scoreBg    = $score >= 80 ? 'green' : ($score >= 60 ? 'yellow' : ($score >= 40 ? 'orange' : 'red'));

    $atsColor = $atsScore === null ? '#9ca3af' : ($atsScore >= 80 ? '#22c55e' : ($atsScore >= 60 ? '#eab308' : ($atsScore >= 40 ? '#f97316' : '#ef4444')));

    $sectionLabels = [
        'formato'      => ['label' => 'Formato', 'icon' => 'fa-file-alt'],
        'contenido'    => ['label' => 'Contenido', 'icon' => 'fa-align-left'],
        'experiencia'  => ['label' => 'Experiencia', 'icon' => 'fa-briefcase'],
        'habilidades'  => ['label' => 'Habilidades', 'icon' => 'fa-tools'],
        'educacion'    => ['label' => 'Educación', 'icon' => 'fa-graduation-cap'],
    ];

    $priorityConfig = [
        'alta'  => ['bg' => 'bg-red-50',    'border' => 'border-red-200',   'badge' => 'bg-red-100 text-red-700',   'icon' => 'fa-fire text-red-500',        'label' => 'Alta'],
        'media' => ['bg' => 'bg-amber-50',  'border' => 'border-amber-200', 'badge' => 'bg-amber-100 text-amber-700','icon' => 'fa-exclamation text-amber-500','label' => 'Media'],
        'baja'  => ['bg' => 'bg-blue-50',   'border' => 'border-blue-200',  'badge' => 'bg-blue-100 text-blue-700', 'icon' => 'fa-info-circle text-blue-400', 'label' => 'Baja'],
    ];
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 gap-4">
        <div>
            <a href="{{ route('analysis.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-semibold flex items-center gap-1 mb-2">
                <i class="fas fa-arrow-left text-xs"></i> Volver al historial
            </a>
            <h1 class="text-3xl font-extrabold text-gray-900">Resultado del Análisis</h1>
            <p class="text-gray-400 mt-1 flex items-center gap-2 text-sm">
                <i class="fas fa-file-pdf text-red-400"></i> {{ $analysis->original_filename }}
                <span class="text-gray-300">·</span>
                <i class="fas fa-clock text-gray-300"></i> {{ $analysis->created_at->diffForHumans() }}
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <form method="POST" action="{{ route('analysis.destroy', $analysis) }}" onsubmit="return confirm('¿Eliminar este análisis? Esta acción no se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-xl font-semibold hover:bg-red-100 transition text-sm ring-1 ring-red-200">
                    <i class="fas fa-trash-alt"></i> Eliminar
                </button>
            </form>
            <a href="{{ route('analysis.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-orange-500 to-amber-600 text-white px-5 py-2.5 rounded-xl font-bold hover:opacity-90 transition shadow-lg shadow-orange-200/50 text-sm">
                <i class="fas fa-plus"></i> Nuevo Análisis
            </a>
        </div>
    </div>

    @if(!$hasSubscription)
        @php $expiresAt = $analysis->created_at->addHours(24); @endphp
        @if($expiresAt->isFuture())
            <div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl px-5 py-3 text-sm text-amber-700 flex items-center gap-2">
                <i class="fas fa-hourglass-half"></i>
                Este análisis se eliminará automáticamente {{ $expiresAt->diffForHumans() }}.
                <a href="{{ route('plans.index') }}" class="underline font-semibold ml-1">Mejora tu plan</a> para conservarlo.
            </div>
        @endif
    @endif

    @if($analysis->status === 'completed')

        {{-- ===== HERO: Score + ATS + Resumen ===== --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">

                {{-- Score principal --}}
                <div class="flex flex-col items-center">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Puntaje General</p>
                    <div class="relative inline-flex items-center justify-center" style="width:140px;height:140px;">
                        <svg viewBox="0 0 36 36" style="width:140px;height:140px;transform:rotate(-90deg);">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#f3f4f6" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="{{ $scoreColor }}" stroke-width="3" stroke-dasharray="{{ $score }}, 100" stroke-linecap="round"/>
                        </svg>
                        <span class="absolute text-4xl font-black" style="color:{{ $scoreColor }}">{{ $score }}</span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-center">
                        @if($score >= 80) <span class="text-green-600"><i class="fas fa-trophy mr-1"></i>¡Excelente CV!</span>
                        @elseif($score >= 60) <span class="text-yellow-600"><i class="fas fa-thumbs-up mr-1"></i>Buen CV, puede mejorar</span>
                        @elseif($score >= 40) <span class="text-orange-600"><i class="fas fa-exclamation-circle mr-1"></i>CV aceptable</span>
                        @else <span class="text-red-600"><i class="fas fa-exclamation-triangle mr-1"></i>Necesita mejoras</span>
                        @endif
                    </p>
                </div>

                {{-- ATS Score --}}
                @if($atsScore !== null)
                <div class="flex flex-col items-center border-l border-r border-gray-100 px-4">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Compatibilidad ATS</p>
                    <div class="relative inline-flex items-center justify-center" style="width:140px;height:140px;">
                        <svg viewBox="0 0 36 36" style="width:140px;height:140px;transform:rotate(-90deg);">
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="#f3f4f6" stroke-width="3"/>
                            <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="{{ $atsColor }}" stroke-width="3" stroke-dasharray="{{ $atsScore }}, 100" stroke-linecap="round"/>
                        </svg>
                        <span class="absolute text-4xl font-black" style="color:{{ $atsColor }}">{{ $atsScore }}</span>
                    </div>
                    <p class="mt-2 text-xs text-gray-500 text-center">Qué tan bien lo leerán<br>los sistemas automáticos</p>
                </div>
                @endif

                {{-- Resumen ejecutivo --}}
                @if(!empty($ad['resumen']))
                <div class="{{ $atsScore !== null ? '' : 'md:col-span-2' }}">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Resumen Ejecutivo</p>
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $ad['resumen'] }}</p>
                </div>
                @endif

            </div>
        </div>

        {{-- ===== Puntuaciones por sección ===== --}}
        @if(!empty($ad['puntuaciones']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-chart-bar text-indigo-600"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Puntuación por Sección</h2>
            </div>
            <div class="space-y-4">
                @foreach($sectionLabels as $key => $meta)
                    @if(isset($ad['puntuaciones'][$key]))
                        @php
                            $val = (int) $ad['puntuaciones'][$key];
                            $barColor = $val >= 70 ? 'bg-green-500' : ($val >= 50 ? 'bg-amber-400' : ($val >= 30 ? 'bg-orange-500' : 'bg-red-500'));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700 flex items-center gap-2">
                                    <i class="fas {{ $meta['icon'] }} text-gray-400 w-4 text-center"></i>
                                    {{ $meta['label'] }}
                                </span>
                                <span class="text-sm font-bold" style="color: {{ $val >= 70 ? '#22c55e' : ($val >= 50 ? '#eab308' : ($val >= 30 ? '#f97316' : '#ef4444')) }}">{{ $val }}/100</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2.5">
                                <div class="{{ $barColor }} h-2.5 rounded-full transition-all" style="width: {{ $val }}%"></div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- ===== Fortalezas y Debilidades ===== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

            {{-- Fortalezas --}}
            @if(!empty($ad['fortalezas']))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Fortalezas</h2>
                    <span class="ml-auto bg-green-100 text-green-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ count($ad['fortalezas']) }}</span>
                </div>
                <ul class="space-y-3">
                    @foreach($ad['fortalezas'] as $item)
                    <li class="bg-green-50 border border-green-100 rounded-xl p-3.5">
                        <p class="text-sm font-semibold text-green-800 flex items-start gap-2">
                            <i class="fas fa-plus-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                            {{ $item['titulo'] ?? $item }}
                        </p>
                        @if(is_array($item) && !empty($item['descripcion']))
                        <p class="text-xs text-green-700 mt-1 ml-5 leading-relaxed">{{ $item['descripcion'] }}</p>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Debilidades --}}
            @if(!empty($ad['debilidades']))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-times-circle text-red-500"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Áreas de Mejora</h2>
                    <span class="ml-auto bg-red-100 text-red-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ count($ad['debilidades']) }}</span>
                </div>
                <ul class="space-y-3">
                    @foreach($ad['debilidades'] as $item)
                    <li class="bg-red-50 border border-red-100 rounded-xl p-3.5">
                        <p class="text-sm font-semibold text-red-800 flex items-start gap-2">
                            <i class="fas fa-minus-circle text-red-400 mt-0.5 flex-shrink-0"></i>
                            {{ $item['titulo'] ?? $item }}
                        </p>
                        @if(is_array($item) && !empty($item['descripcion']))
                        <p class="text-xs text-red-700 mt-1 ml-5 leading-relaxed">{{ $item['descripcion'] }}</p>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

        </div>

        {{-- ===== Sugerencias priorizadas ===== --}}
        @if(!empty($ad['sugerencias']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-lightbulb text-amber-600"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Plan de Acción</h2>
                <span class="text-xs text-gray-400 ml-1">Sugerencias ordenadas por prioridad</span>
            </div>
            <div class="space-y-3">
                @php
                    $ordered = collect($ad['sugerencias'])->sortBy(function($s) {
                        $p = is_array($s) ? ($s['prioridad'] ?? 'baja') : 'baja';
                        return ['alta' => 0, 'media' => 1, 'baja' => 2][$p] ?? 2;
                    })->values();
                @endphp
                @foreach($ordered as $idx => $sug)
                    @php
                        $prio = is_array($sug) ? ($sug['prioridad'] ?? 'baja') : 'baja';
                        $cfg  = $priorityConfig[$prio] ?? $priorityConfig['baja'];
                    @endphp
                    <div class="{{ $cfg['bg'] }} {{ $cfg['border'] }} border rounded-xl p-4 flex items-start gap-4">
                        <div class="flex flex-col items-center gap-1 flex-shrink-0">
                            <span class="w-7 h-7 bg-white rounded-full flex items-center justify-center text-xs font-bold text-gray-500 shadow-sm">{{ $idx + 1 }}</span>
                            <span class="{{ $cfg['badge'] }} text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">{{ $cfg['label'] }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-800 flex items-start gap-2">
                                <i class="fas {{ $cfg['icon'] }} mt-0.5 flex-shrink-0"></i>
                                {{ is_array($sug) ? ($sug['accion'] ?? $sug) : $sug }}
                            </p>
                            @if(is_array($sug) && !empty($sug['detalle']))
                            <p class="text-xs text-gray-600 mt-1 ml-5 leading-relaxed">{{ $sug['detalle'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ===== Palabras Clave ===== --}}
        @if(!empty($ad['palabras_clave']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-tags text-purple-600"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-900">Palabras Clave</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @if(!empty($ad['palabras_clave']['presentes']))
                <div>
                    <p class="text-xs font-bold text-green-600 uppercase tracking-wider mb-3 flex items-center gap-1">
                        <i class="fas fa-check-circle"></i> Presentes en tu CV
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($ad['palabras_clave']['presentes'] as $kw)
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full border border-green-200">
                            {{ $kw }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
                @if(!empty($ad['palabras_clave']['faltantes']))
                <div>
                    <p class="text-xs font-bold text-red-500 uppercase tracking-wider mb-3 flex items-center gap-1">
                        <i class="fas fa-times-circle"></i> Faltan en tu CV
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($ad['palabras_clave']['faltantes'] as $kw)
                        <span class="bg-red-50 text-red-700 text-xs font-semibold px-3 py-1 rounded-full border border-red-200">
                            {{ $kw }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- ===== Fallback: análisis básico sin analysis_data ===== --}}
        @if(!$ad)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @if($analysis->feedback && count($analysis->feedback))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-primary-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-comments text-primary-600"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Feedback</h2>
                </div>
                <ul class="space-y-3">
                    @foreach($analysis->feedback as $item)
                    <li class="flex items-start gap-3 text-sm text-gray-700 bg-gray-50 rounded-xl p-3">
                        <i class="fas fa-circle text-primary-400 text-[6px] mt-2 flex-shrink-0"></i>
                        <span>{{ $item }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if($analysis->suggestions && count($analysis->suggestions))
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-9 h-9 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">Sugerencias de Mejora</h2>
                </div>
                <ul class="space-y-3">
                    @foreach($analysis->suggestions as $suggestion)
                    <li class="flex items-start gap-3 bg-gradient-to-r from-yellow-50 to-amber-50 rounded-xl p-3 border border-yellow-100/50">
                        <div class="w-5 h-5 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-arrow-right text-yellow-600 text-[8px]"></i>
                        </div>
                        <span class="text-sm text-gray-700">{{ $suggestion }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @endif

    @elseif($analysis->status === 'failed')
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Error en el Análisis</h2>
            @if($analysis->feedback && count($analysis->feedback))
                @foreach($analysis->feedback as $item)
                    <p class="text-gray-600">{{ $item }}</p>
                @endforeach
            @else
                <p class="text-gray-600">No se pudo completar el análisis. Intenta de nuevo.</p>
            @endif
            <a href="{{ route('analysis.create') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-primary-700 transition mt-6">
                <i class="fas fa-redo"></i> Intentar de nuevo
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
            <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-spinner fa-spin text-primary-600 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-gray-900 mb-2">Analizando...</h2>
            <p class="text-gray-500">El análisis está en proceso. Recarga la página en unos momentos.</p>
        </div>
    @endif

</div>
@endsection
