<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') - Colmi CV</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' },
                        admin: { 800: '#1e293b', 900: '#0f172a', 950: '#020617' }
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); }
        .sidebar-link.active { border-right: 3px solid #3b82f6; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px -5px rgba(0,0,0,0.1); }
    </style>
    @stack('styles')
</head>
<body class="h-full bg-gray-100 font-sans antialiased" x-data="{ sidebarOpen: true, mobileSidebar: false }">

    <!-- Mobile Overlay -->
    <div x-show="mobileSidebar" x-cloak @click="mobileSidebar = false"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed top-0 left-0 z-50 h-full w-64 bg-admin-900 text-white flex flex-col transition-transform duration-300 lg:z-30">

        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-bolt text-white text-sm"></i>
            </div>
            <div>
                <span class="text-lg font-extrabold tracking-tight">Colmi CV</span>
                <span class="block text-[10px] text-blue-400 font-semibold uppercase tracking-widest -mt-0.5">Admin Panel</span>
            </div>
            <button @click="mobileSidebar = false" class="ml-auto lg:hidden text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-4 px-3 space-y-1 overflow-y-auto">
            <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Principal</p>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-chart-pie w-5 text-center"></i>
                Dashboard
            </a>

            <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Gestión</p>

            <a href="{{ route('admin.users') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.users*') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-users w-5 text-center"></i>
                Usuarios
                <span class="ml-auto bg-blue-500/20 text-blue-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ \App\Models\User::count() }}</span>
            </a>

            <a href="{{ route('admin.plans') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.plans*') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-tags w-5 text-center"></i>
                Planes
            </a>

            <a href="{{ route('admin.cvs') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.cvs*') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-file-alt w-5 text-center"></i>
                Currículums
                <span class="ml-auto bg-green-500/20 text-green-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ \App\Models\Cv::count() }}</span>
            </a>

            <a href="{{ route('admin.tickets.index') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.tickets*') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-ticket w-5 text-center"></i>
                Tickets
                @php $openTickets = \App\Models\Ticket::where('status', 'open')->count(); @endphp
                @if($openTickets > 0)
                    <span class="ml-auto bg-yellow-500/20 text-yellow-400 text-xs font-bold px-2 py-0.5 rounded-full">{{ $openTickets }}</span>
                @endif
            </a>

            <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mt-6 mb-2">Sistema</p>

            <a href="{{ route('admin.settings') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.settings') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-cog w-5 text-center"></i>
                Configuración
            </a>

            <a href="{{ route('admin.maintenance') }}"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.maintenance*') ? 'active bg-white/10 text-white' : 'text-gray-400 hover:text-white' }}">
                <i class="fas fa-hard-hat w-5 text-center"></i>
                Mantenimiento
                @if(\App\Models\SiteSetting::isMaintenanceMode())
                    <span class="ml-auto bg-red-500/20 text-red-400 text-xs font-bold px-2 py-0.5 rounded-full">ON</span>
                @endif
            </a>
        </nav>

        <!-- User Card -->
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-rose-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 truncate">Administrador</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-500 hover:text-red-400 transition" title="Cerrar sesión">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-20">
            <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                <div class="flex items-center gap-4">
                    <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden text-gray-500 hover:text-gray-700">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-xs text-gray-400">@yield('page-description', '')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-50 px-3 py-1.5 rounded-lg">
                        <i class="fas fa-clock"></i>
                        {{ now()->format('d M Y, H:i') }}
                    </span>
                    <a href="{{ route('home') }}" target="_blank" class="text-gray-400 hover:text-primary-600 transition" title="Ver sitio web">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600"><i class="fas fa-times"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 bg-white px-6 py-4">
            <div class="flex items-center justify-between text-xs text-gray-400">
                <p>&copy; {{ date('Y') }} Colmi CV — Panel de Administración</p>
                <p>Laravel {{ app()->version() }} · PHP {{ phpversion() }}</p>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
