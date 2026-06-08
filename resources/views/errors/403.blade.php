<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sin permiso — Colmi CV</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' }
                    },
                    fontFamily: { sans: ['Inter','system-ui','sans-serif'] }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="h-full bg-gray-50 font-sans antialiased flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <div class="w-24 h-24 bg-red-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-lock text-red-500 text-4xl"></i>
        </div>
        <p class="text-7xl font-black text-gray-200 leading-none mb-2">403</p>
        <h1 class="text-2xl font-bold text-gray-900 mb-3">Acceso denegado</h1>
        <p class="text-gray-500 mb-8 leading-relaxed">
            {{ $exception->getMessage() ?: 'No tienes permiso para ver esta página.' }}
        </p>
        <div class="flex items-center justify-center gap-3">
            @auth
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-700 transition text-sm">
                <i class="fas fa-house"></i> Ir al dashboard
            </a>
            @else
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2 bg-primary-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-700 transition text-sm">
                <i class="fas fa-sign-in-alt"></i> Iniciar sesión
            </a>
            @endauth
            <a href="javascript:history.back()"
               class="inline-flex items-center gap-2 border border-gray-300 text-gray-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition text-sm">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
</body>
</html>
