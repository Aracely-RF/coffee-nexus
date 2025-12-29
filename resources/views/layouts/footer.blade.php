<footer class="bg-gray-900 text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Logo y descripción -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-3 mb-4">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-amber-600 to-amber-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-coffee text-white text-xl"></i>
                    </div>
                    <span class="font-display text-2xl font-bold">Coffee Nexus</span>
                </div>
                <p class="text-gray-400 mb-4">
                    La experiencia de café más avanzada con pedidos en tiempo real y seguimiento instantáneo.
                </p>
                <div class="flex space-x-4">
                    <a href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#"
                        class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-amber-600 transition">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>

            <!-- Enlaces -->
            <div>
                <h3 class="font-bold text-lg mb-4">Enlaces</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><a href="{{ route('menu') }}" class="hover:text-amber-500 transition">Menú</a></li>
                    <li><a href="#" class="hover:text-amber-500 transition">Nosotros</a></li>
                    <li><a href="#" class="hover:text-amber-500 transition">Contacto</a></li>
                </ul>
            </div>

            <!-- Contacto -->
            <div>
                <h3 class="font-bold text-lg mb-4">Contacto</h3>
                <ul class="space-y-2 text-gray-400">
                    <li><i class="fas fa-phone mr-2"></i>+51 123 456 789</li>
                    <li><i class="fas fa-envelope mr-2"></i>info@coffeenexus.com</li>
                    <li><i class="fas fa-map-marker-alt mr-2"></i>Puno, Perú</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
            <p>&copy; {{ date('Y') }} Coffee Nexus. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
