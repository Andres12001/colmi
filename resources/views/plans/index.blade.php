@extends('layouts.app')
@section('title', 'Planes y Precios')
@section('meta_description', 'Elige el plan de Colmi CV que mejor se adapte a ti. Plan gratuito disponible. Crea curriculums ilimitados con IA y accede a análisis avanzados de CV.')

@section('content')
<style>
    #plans-wrap.mode-usd .show-clp { display: none !important; }
    #plans-wrap.mode-clp .show-usd { display: none !important; }
    .btn-toggle { transition: all .2s; }
    .btn-toggle.active { background: white; box-shadow: 0 1px 4px rgba(0,0,0,.12); font-weight: 700; color: #111; }
    .btn-toggle:not(.active) { color: #6b7280; }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 px-4 py-1.5 rounded-full text-sm font-semibold mb-4">
            <i class="fas fa-sparkles"></i> Planes & Precios
        </div>
        <h1 class="text-4xl font-extrabold text-gray-900 mb-3">Elige el plan perfecto para ti</h1>
        <p class="text-gray-500 max-w-lg mx-auto">Comienza gratis y escala cuando lo necesites. Todos los planes incluyen plantillas profesionales y IA.</p>

        @if($currentPlan)
            <div class="mt-4 inline-flex items-center gap-2 bg-green-50 text-green-700 px-4 py-2 rounded-xl text-sm font-medium ring-1 ring-green-200">
                <i class="fas fa-check-circle"></i> Tu plan actual: <strong>{{ $currentPlan->name }}</strong>
            </div>
        @endif

        <!-- Toggle moneda -->
        <div class="mt-6 inline-flex items-center bg-gray-100 rounded-2xl p-1 gap-1">
            <button id="btn-usd" onclick="setCurrency('usd')" class="btn-toggle active flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm">
                🌎 Internacional (USD)
            </button>
            <button id="btn-clp" onclick="setCurrency('clp')" class="btn-toggle flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm">
                🇨🇱 Chile (CLP)
            </button>
        </div>
        <p id="label-usd" class="text-xs text-gray-400 mt-2">Pago en dólares · Solo PayPal o tarjeta</p>
        <p id="label-clp" class="text-xs text-gray-400 mt-2" style="display:none">Pago en pesos chilenos · Mercado Pago o PayPal (cobro en USD)</p>
    </div>

    <!-- Planes -->
    <div id="plans-wrap" class="mode-usd grid md:grid-cols-3 gap-6 max-w-5xl mx-auto">
        @foreach($plans as $plan)
            @php
                $isPremium   = $plan->slug === 'premium';
                $isUnlimited = $plan->slug === 'unlimited' || $plan->slug === 'ilimitado';
                $isCurrent   = $currentPlan && $currentPlan->id === $plan->id;
                $gradients   = ['gratuito' => 'from-gray-50 to-white', 'premium' => 'from-primary-50/50 to-white', 'ilimitado' => 'from-purple-50/50 to-white'];
                $gradient    = $gradients[$plan->slug] ?? 'from-gray-50 to-white';
                $clpPrice    = $plan->mpPrice?->price;
                $centavos    = str_pad(($plan->price * 100) % 100, 2, '0', STR_PAD_LEFT);
            @endphp
            <div class="relative bg-gradient-to-b {{ $gradient }} rounded-2xl {{ $isPremium ? 'border-2 border-primary-400 ring-4 ring-primary-100 scale-105 z-10' : 'border border-gray-200' }} p-8 hover-lift shadow-sm flex flex-col">
                @if($isPremium)
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-primary-600 to-primary-700 text-white text-xs px-5 py-1.5 rounded-full font-bold shadow-lg flex items-center gap-1.5">
                        <i class="fas fa-fire"></i> Más Popular
                    </div>
                @endif
                @if($isUnlimited)
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-gradient-to-r from-purple-600 to-violet-700 text-white text-xs px-5 py-1.5 rounded-full font-bold shadow-lg flex items-center gap-1.5">
                        <i class="fas fa-infinity"></i> Todo incluido
                    </div>
                @endif

                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $plan->name }}</h3>

                <!-- Precio -->
                @if($plan->price == 0)
                    <div class="flex items-baseline gap-1 mb-6">
                        <span class="text-5xl font-black text-gray-900">$0</span>
                        <span class="text-lg text-gray-400 font-medium">gratis</span>
                    </div>
                @else
                    <!-- USD -->
                    <div class="show-usd flex items-baseline gap-1 mb-1">
                        <span class="text-5xl font-black text-gray-900">${{ number_format($plan->price, 0) }}</span>
                        <span class="text-lg text-gray-400 font-medium">.{{ $centavos }} USD/mes</span>
                    </div>
                    <!-- CLP -->
                    <div class="show-clp flex items-baseline gap-1 mb-1">
                        @if($clpPrice)
                            <span class="text-5xl font-black text-gray-900">${{ number_format($clpPrice, 0, ',', '.') }}</span>
                            <span class="text-lg text-gray-400 font-medium">CLP/mes</span>
                        @else
                            <span class="text-5xl font-black text-gray-900">${{ number_format($plan->price, 0) }}</span>
                            <span class="text-lg text-gray-400 font-medium">.{{ $centavos }} USD/mes</span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mb-5">Pago único • Sin renovación automática</p>
                @endif

                <!-- Features -->
                <div class="border-t border-gray-100 pt-5 mb-6 flex-1">
                    <ul class="space-y-3 text-sm">
                        @if($plan->features)
                            @foreach($plan->features as $feature)
                                <li class="flex items-center gap-3">
                                    <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-green-600 text-[10px]"></i></div>
                                    <span class="text-gray-700">{{ $feature }}</span>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Botones -->
                @if($isCurrent)
                    <div class="text-center bg-gray-100 text-gray-500 px-6 py-3 rounded-xl font-bold text-sm">
                        <i class="fas fa-check-circle mr-1"></i> Plan Actual
                    </div>
                @elseif($plan->slug === 'gratuito')
                    <div class="text-center bg-gray-50 text-gray-400 px-6 py-3 rounded-xl font-medium text-sm">
                        Plan base incluido
                    </div>
                @else
                    <!-- USD: solo PayPal -->
                    <div class="show-usd space-y-2">
                        <form method="POST" action="{{ route('plans.subscribe', $plan) }}">
                            @csrf
                            <button type="submit" class="w-full {{ $isPremium ? 'bg-gradient-to-r from-primary-600 to-primary-700 shadow-lg shadow-primary-200/50' : 'bg-gradient-to-r from-gray-800 to-gray-900' }} text-white px-6 py-3 rounded-xl font-bold transition hover:opacity-90 text-sm">
                                <i class="fab fa-paypal mr-1.5"></i> Pagar con PayPal o Tarjeta
                            </button>
                        </form>
                        <p class="text-xs text-gray-400 text-center">Cobro en USD · Pago único mensual</p>
                    </div>

                    <!-- CLP: MP + PayPal -->
                    <div class="show-clp space-y-2">
                        @if($clpPrice)
                            <form method="POST" action="{{ route('plans.subscribe.mp', $plan) }}">
                                @csrf
                                <button type="submit" class="w-full bg-gradient-to-r from-[#009ee3] to-[#00bcff] text-white px-6 py-3 rounded-xl font-bold transition hover:opacity-90 text-sm shadow-lg shadow-blue-200/50">
                                    <i class="fas fa-credit-card mr-1.5"></i> Mercado Pago · ${{ number_format($clpPrice, 0, ',', '.') }} CLP
                                </button>
                            </form>
                        @else
                            <div class="text-center bg-blue-50 text-blue-600 px-4 py-3 rounded-xl text-xs font-medium border border-blue-100">
                                <i class="fas fa-info-circle mr-1"></i> Precio CLP no configurado aún — usa PayPal
                            </div>
                        @endif
                        <form method="POST" action="{{ route('plans.subscribe', $plan) }}">
                            @csrf
                            <button type="submit" class="w-full border border-gray-300 text-gray-500 px-6 py-2.5 rounded-xl font-semibold transition hover:bg-gray-50 text-sm">
                                <i class="fab fa-paypal mr-1.5"></i> PayPal (cobro en USD)
                            </button>
                        </form>
                        <p class="text-xs text-gray-400 text-center">Sin renovación automática</p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Trust badges -->
    <div class="mt-14 text-center">
        <div class="flex flex-wrap items-center justify-center gap-8 text-sm text-gray-400">
            <span class="flex items-center gap-2"><i class="fas fa-shield-alt text-green-400"></i> Pago seguro</span>
            <span class="flex items-center gap-2"><i class="fas fa-undo text-primary-400"></i> Sin renovación automática</span>
            <span class="flex items-center gap-2"><i class="fas fa-headset text-purple-400"></i> Soporte incluido</span>
            <span class="flex items-center gap-2"><i class="fas fa-lock text-gray-400"></i> SSL encriptado</span>
        </div>
    </div>

    <!-- FAQ -->
    <div class="max-w-2xl mx-auto mt-16" x-data="{ open: null }">
        <h2 class="text-2xl font-extrabold text-gray-900 text-center mb-8">Preguntas frecuentes</h2>
        <div class="space-y-3">
            @php
                $faqs = [
                    ['q' => '¿Puedo cambiar de plan después?', 'a' => 'Sí, puedes cambiar tu plan en cualquier momento. El nuevo plan se activa de inmediato por 30 días. Los días restantes del plan anterior no se acreditan.'],
                    ['q' => '¿Qué métodos de pago aceptan?', 'a' => 'Para usuarios internacionales aceptamos PayPal y tarjetas en USD. Para Chile aceptamos Mercado Pago en CLP, y también PayPal en USD.'],
                    ['q' => '¿El pago es recurrente?', 'a' => 'No. Cada pago es único por 30 días. No se cobra automáticamente. Cuando expire tu plan, vuelves al plan gratuito y puedes renovar manualmente.'],
                    ['q' => '¿Los CVs se eliminan si bajo de plan?', 'a' => 'No. Tus CVs siempre permanecen guardados. Si bajas de plan, solo se limita la creación de nuevos CVs.'],
                ];
            @endphp
            @foreach($faqs as $i => $faq)
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
                <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex items-center justify-between px-6 py-4 text-left text-sm font-semibold text-gray-900 hover:bg-gray-50 transition">
                    {{ $faq['q'] }}
                    <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-200" :class="open === {{ $i }} ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open === {{ $i }}" x-collapse class="px-6 pb-4 text-sm text-gray-600">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script>
function setCurrency(mode) {
    document.getElementById('plans-wrap').className = 'mode-' + mode + ' grid md:grid-cols-3 gap-6 max-w-5xl mx-auto';
    document.getElementById('label-usd').style.display = mode === 'usd' ? '' : 'none';
    document.getElementById('label-clp').style.display = mode === 'clp' ? '' : 'none';
    document.getElementById('btn-usd').classList.toggle('active', mode === 'usd');
    document.getElementById('btn-clp').classList.toggle('active', mode === 'clp');
}
</script>
@endpush
@endsection
