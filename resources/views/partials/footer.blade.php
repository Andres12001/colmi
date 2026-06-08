<footer class="bg-gray-900 text-gray-400 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 pb-12 border-b border-gray-800">
            <div class="md:col-span-1">
                <div class="flex items-center mb-4">
                    <img src="/logo-transparent.png" alt="Colmi CV" class="h-12 w-auto brightness-0 invert">
                </div>
                <p class="text-sm leading-relaxed">Generador de CVs profesionales potenciado por inteligencia artificial.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Producto</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}#features" class="hover:text-white transition">Características</a></li>
                    <li><a href="{{ route('home') }}#templates" class="hover:text-white transition">Plantillas</a></li>
                    <li><a href="{{ route('home') }}#pricing" class="hover:text-white transition">Precios</a></li>
                    <li><a href="{{ route('home') }}#faq" class="hover:text-white transition">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Cuenta</h4>
                <ul class="space-y-2.5 text-sm">
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a></li>
                        <li><a href="{{ route('cvs.index') }}" class="hover:text-white transition">Mis CVs</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-white transition"><i class="fas fa-envelope mr-1"></i>Contáctanos</a></li>
                    @else
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Registrarse</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Iniciar Sesión</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Legal</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-white transition">Términos de Servicio</a></li>
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-white transition">Política de Privacidad</a></li>
                    <li><a href="{{ route('legal.cookies') }}" class="hover:text-white transition">Cookies</a></li>
                </ul>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center justify-between pt-8 text-sm">
            <p>&copy; {{ date('Y') }} Colmi CV. Todos los derechos reservados.</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition"><i class="fab fa-twitter"></i></a>
                <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition"><i class="fab fa-instagram"></i></a>
                <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
</footer>
