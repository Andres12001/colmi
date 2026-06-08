<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Colmi CV') | Generador de CV con IA</title>
    <meta name="description" content="@yield('meta_description', 'Accede a Colmi CV y crea tu curriculum vitae profesional con inteligencia artificial. Gratis para siempre.')">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/logo-transparent.png">
    <meta property="og:title" content="@yield('title', 'Colmi CV') | Generador de CV con IA">
    <meta property="og:description" content="@yield('meta_description', 'Crea tu curriculum vitae profesional con inteligencia artificial en Colmi CV.')">
    <meta property="og:image" content="https://colmi.cl/og-image.png">
    <meta property="og:site_name" content="Colmi CV">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a' },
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
        .bg-mesh { background-image: radial-gradient(at 40% 20%, rgba(37,99,235,0.08) 0px, transparent 50%), radial-gradient(at 80% 0%, rgba(124,58,237,0.08) 0px, transparent 50%), radial-gradient(at 0% 50%, rgba(236,72,153,0.06) 0px, transparent 50%); }
    </style>
</head>
<body class="h-full bg-gray-50 bg-mesh font-sans antialiased">
    <div class="min-h-full flex">
        <!-- Left side - branding (hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-primary-600 via-primary-700 to-blue-800 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=%2240%22 height=%2240%22 viewBox=%220 0 40 40%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22%23fff%22 fill-opacity=%220.05%22%3E%3Cpath d=%22M20 20h20v20H20z%22/%3E%3C/g%3E%3C/svg%3E')]"></div>
            <div class="relative flex flex-col justify-center px-16 text-white">
                <a href="{{ route('home') }}" class="flex items-center mb-12">
                    <img src="/logo-transparent.png" alt="Colmi CV" class="h-16 w-auto brightness-0 invert">
                </a>
                <h2 class="text-4xl font-black leading-tight mb-6">Crea tu CV<br>profesional con<br>inteligencia artificial</h2>
                <p class="text-blue-100 text-lg leading-relaxed mb-10 max-w-md">Más de 2,500 profesionales ya usan ColmiCV para crear currículums que consiguen entrevistas.</p>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center"><i class="fas fa-robot text-sm"></i></div>
                        <span class="text-blue-100">Asistente de IA que escribe por ti</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center"><i class="fas fa-palette text-sm"></i></div>
                        <span class="text-blue-100">7 plantillas profesionales</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center"><i class="fas fa-file-pdf text-sm"></i></div>
                        <span class="text-blue-100">Exportación PDF de alta calidad</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side - form -->
        <div class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full">
                <div class="text-center mb-8 lg:hidden">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center mb-4">
                        <img src="/logo-transparent.png" alt="Colmi CV" class="h-16 w-auto">
                    </a>
                    <p class="text-gray-500 mt-1">Generador de CVs Profesionales con IA</p>
                </div>
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
