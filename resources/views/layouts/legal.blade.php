<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Legal') - Colmi CV | Generador de CV con IA</title>
    <meta name="description" content="@yield('meta_description', 'Documentos legales de Colmi CV, el generador de curriculum vitae con inteligencia artificial para Chile y Latinoamérica.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Legal') - Colmi CV">
    <meta property="og:description" content="@yield('meta_description', 'Documentos legales de Colmi CV.')">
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
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Header -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-white text-sm"></i>
                </div>
                <span class="text-xl font-extrabold text-gray-900">Colmi<span class="text-primary-600">CV</span></span>
            </a>
            <nav class="flex items-center gap-4 text-sm text-gray-500">
                <a href="{{ route('legal.terms') }}" class="hover:text-primary-600 transition {{ request()->routeIs('legal.terms') ? 'text-primary-600 font-semibold' : '' }}">Términos</a>
                <a href="{{ route('legal.privacy') }}" class="hover:text-primary-600 transition {{ request()->routeIs('legal.privacy') ? 'text-primary-600 font-semibold' : '' }}">Privacidad</a>
                <a href="{{ route('legal.cookies') }}" class="hover:text-primary-600 transition {{ request()->routeIs('legal.cookies') ? 'text-primary-600 font-semibold' : '' }}">Cookies</a>
            </nav>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Page Header -->
        <div class="mb-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-primary-50 rounded-2xl flex items-center justify-center">
                    <i class="@yield('icon', 'fas fa-file-contract') text-primary-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">@yield('heading')</h1>
                    <p class="text-sm text-gray-400 mt-0.5">Última actualización: {{ date('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Document -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-10">
            <div class="divide-y divide-gray-100">
                @yield('content')
            </div>
        </div>

        <!-- Navigation between legal pages -->
        <div class="mt-8 flex flex-wrap gap-3 justify-center">
            <a href="{{ route('legal.terms') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('legal.terms') ? 'bg-primary-600 text-white shadow-lg shadow-primary-200/50' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}">
                <i class="fas fa-file-contract mr-1.5"></i>Términos de Servicio
            </a>
            <a href="{{ route('legal.privacy') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('legal.privacy') ? 'bg-primary-600 text-white shadow-lg shadow-primary-200/50' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}">
                <i class="fas fa-shield-alt mr-1.5"></i>Política de Privacidad
            </a>
            <a href="{{ route('legal.cookies') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('legal.cookies') ? 'bg-primary-600 text-white shadow-lg shadow-primary-200/50' : 'bg-white border border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}">
                <i class="fas fa-cookie-bite mr-1.5"></i>Política de Cookies
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 mt-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} Colmi CV. Todos los derechos reservados.</p>
            <a href="{{ route('home') }}" class="text-primary-600 hover:text-primary-700 font-medium transition">
                <i class="fas fa-arrow-left mr-1"></i>Volver al inicio
            </a>
        </div>
    </footer>
</body>
</html>
