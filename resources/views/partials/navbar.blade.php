{{-- ╔═══════════════════════════════════════════╗ --}}
{{-- ║   SIDEBAR LATERAL FIJO + TOPBAR MÓVIL    ║ --}}
{{-- ╚═══════════════════════════════════════════╝ --}}

<div x-data="{ open: false, profileOpen: false }">

    {{-- ════════ TOPBAR MÓVIL ════════ --}}
    <div class="lg:hidden fixed top-0 left-0 right-0 z-40 bg-[#0f172a] border-b border-white/5 px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="/logo-transparent.png" alt="Colmi" class="h-10 w-auto brightness-0 invert">
        </a>
        <button @click="open = true" class="w-10 h-10 flex items-center justify-center rounded-xl text-white hover:bg-white/10 transition">
            <i class="fas fa-bars text-lg"></i>
        </button>
    </div>

    {{-- ════════ OVERLAY MÓVIL ════════ --}}
    <div x-show="open" x-cloak
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="open = false"
         class="lg:hidden fixed inset-0 z-40 bg-black/60 backdrop-blur-sm"></div>

    {{-- ════════ SIDEBAR ════════ --}}
    <aside class="fixed top-0 left-0 z-50 h-screen w-64 bg-[#0f172a] text-white border-r border-white/5 transition-transform duration-300 lg:translate-x-0"
           :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           style="background: linear-gradient(180deg, #0f172a 0%, #131c36 100%);">

        {{-- Glow decorativo --}}
        <div class="absolute top-0 right-0 w-32 h-32 pointer-events-none opacity-50"
             style="background: radial-gradient(circle, rgba(99,102,241,.2) 0%, transparent 65%);"></div>

        <div class="relative flex flex-col h-full">

            {{-- ── LOGO + close móvil ── --}}
            <div class="flex items-center justify-between px-5 pt-5 pb-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <img src="/logo-transparent.png" alt="Colmi" class="h-14 w-auto brightness-0 invert">
                </a>
                <button @click="open = false" class="lg:hidden w-9 h-9 flex items-center justify-center rounded-xl text-white/60 hover:text-white hover:bg-white/10 transition">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>

            {{-- ── NAVEGACIÓN ── --}}
            <nav class="flex-1 px-3 space-y-1 overflow-y-auto">

                <p class="px-3 mb-2 text-[10px] font-bold text-white/30 uppercase tracking-widest">Menú</p>

                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('dashboard')
                             ? 'bg-blue-500/20 text-white border border-blue-400/30 shadow-lg shadow-blue-500/10'
                             : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-500' : 'bg-white/5 group-hover:bg-white/10' }} transition">
                        <i class="fas fa-th-large text-xs"></i>
                    </span>
                    Dashboard
                </a>

                <a href="{{ route('cvs.index') }}"
                   class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('cvs.*')
                             ? 'bg-blue-500/20 text-white border border-blue-400/30 shadow-lg shadow-blue-500/10'
                             : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs('cvs.*') ? 'bg-blue-500' : 'bg-white/5 group-hover:bg-white/10' }} transition">
                        <i class="fas fa-file-alt text-xs"></i>
                    </span>
                    Mis CVs
                </a>

                <a href="{{ route('analysis.index') }}"
                   class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('analysis.*')
                             ? 'bg-blue-500/20 text-white border border-blue-400/30 shadow-lg shadow-blue-500/10'
                             : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs('analysis.*') ? 'bg-blue-500' : 'bg-white/5 group-hover:bg-white/10' }} transition">
                        <i class="fas fa-chart-bar text-xs"></i>
                    </span>
                    Análisis IA
                </a>

                <a href="{{ route('plans.index') }}"
                   class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('plans.*')
                             ? 'bg-blue-500/20 text-white border border-blue-400/30 shadow-lg shadow-blue-500/10'
                             : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs('plans.*') ? 'bg-blue-500' : 'bg-white/5 group-hover:bg-white/10' }} transition">
                        <i class="fas fa-crown text-xs text-yellow-400"></i>
                    </span>
                    Planes
                </a>

                @if(auth()->user()->isAdmin())
                <div class="my-3 mx-3 h-px bg-white/5"></div>
                <a href="{{ route('admin.dashboard') }}"
                   class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('admin.*')
                             ? 'bg-red-500/20 text-white border border-red-400/30'
                             : 'text-red-400/80 hover:text-red-300 hover:bg-red-500/10' }}">
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs('admin.*') ? 'bg-red-500' : 'bg-red-500/10 group-hover:bg-red-500/20' }} transition">
                        <i class="fas fa-shield-halved text-xs"></i>
                    </span>
                    Admin
                </a>
                @endif

                {{-- CTA crear CV --}}
                <div class="pt-5 pb-2">
                    <a href="{{ route('cvs.create') }}"
                       class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-400 hover:to-blue-500 text-white font-bold py-2.5 rounded-xl text-sm transition shadow-lg shadow-blue-900/40">
                        <i class="fas fa-plus text-[10px]"></i> Nuevo CV
                    </a>
                </div>
            </nav>

            {{-- ── PERFIL USUARIO ── --}}
            <div class="border-t border-white/5 px-3 py-3 relative" @click.outside="profileOpen = false">
                <button @click="profileOpen = !profileOpen"
                        class="w-full flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-white/5 transition">
                    <div class="relative flex-shrink-0">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-400 to-violet-500 flex items-center justify-center text-white text-xs font-black border border-white/20 shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-400 rounded-full border-2 border-[#0f172a]"></span>
                    </div>
                    <div class="flex-1 text-left min-w-0">
                        <p class="text-sm font-bold text-white truncate leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-blue-300 leading-none mt-1 truncate font-medium">
                            {{ auth()->user()->currentPlan()?->name ?? 'Gratuito' }}
                        </p>
                    </div>
                    <i class="fas fa-chevron-up text-white/40 text-[10px] transition-transform" :class="profileOpen && 'rotate-180'"></i>
                </button>

                {{-- Menú desplegable --}}
                <div x-show="profileOpen" x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="absolute bottom-full left-3 right-3 mb-2 bg-[#1a2440] rounded-xl shadow-2xl border border-white/10 py-2 overflow-hidden">
                    <div class="px-3 py-2 border-b border-white/5">
                        <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-white/40 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 text-xs text-white/70 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('profile.*') ? 'bg-blue-500/10 text-blue-300' : '' }}">
                        <i class="fas fa-user-circle w-4 text-white/40 text-xs"></i> Mi Perfil
                    </a>
                    <a href="{{ route('plans.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 text-xs text-white/70 hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-crown w-4 text-yellow-400 text-xs"></i> Mejorar Plan
                    </a>
                    <div class="border-t border-white/5 mt-1 pt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center gap-2.5 w-full px-3 py-2 text-xs text-red-400 hover:bg-red-500/10 transition">
                                <i class="fas fa-sign-out-alt w-4 text-xs"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </aside>
</div>
