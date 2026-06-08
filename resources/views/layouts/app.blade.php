<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/logo-transparent.png">
    <title>@yield('title', 'Colmi CV') - Generador de CVs con IA | Colmi CV</title>
    <meta name="description" content="@yield('meta_description', 'Crea tu curriculum vitae profesional con inteligencia artificial. Plantillas modernas, análisis de CV con IA y exportación PDF en Colmi CV.')">
    <meta name="robots" content="@yield('meta_robots', 'noindex, nofollow')">
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Colmi CV') - Generador de CVs con IA">
    <meta property="og:description" content="@yield('meta_description', 'Crea tu curriculum vitae profesional con inteligencia artificial. Plantillas modernas, análisis de CV con IA y exportación PDF.')">
    <meta property="og:image" content="https://colmi.cl/og-image.png">
    <meta property="og:site_name" content="Colmi CV">
    @stack('meta')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' },
                        accent: { 50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac', 400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d' }
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .hover-lift { transition: all 0.3s ease; }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 12px 40px -8px rgba(0,0,0,0.12); }
        .text-gradient { background: linear-gradient(135deg, #2563eb, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .glass { background: rgba(255,255,255,0.85); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>
<body class="h-full bg-gray-50 font-sans antialiased">
    @auth
        @include('partials.navbar')
    @endauth

    <main class="@auth pt-16 lg:pt-0 lg:pl-64 @endauth min-h-screen">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
                 class="fixed top-20 right-4 z-50 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3.5 rounded-xl shadow-lg shadow-green-200/50 flex items-center gap-3 max-w-md">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-check"></i></div>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed top-20 right-4 z-50 bg-gradient-to-r from-red-500 to-rose-600 text-white px-6 py-3.5 rounded-xl shadow-lg shadow-red-200/50 flex items-center gap-3 max-w-md">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-exclamation"></i></div>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif
        @if(session('info'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 class="fixed top-20 right-4 z-50 bg-gradient-to-r from-blue-500 to-primary-600 text-white px-6 py-3.5 rounded-xl shadow-lg shadow-blue-200/50 flex items-center gap-3 max-w-md">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0"><i class="fas fa-info"></i></div>
                <span class="text-sm font-medium">{{ session('info') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
    <div class="lg:pl-64">
        @include('partials.footer')
    </div>
    @include('partials.chatbot')
    @endauth

    @stack('scripts')
</body>
</html>
