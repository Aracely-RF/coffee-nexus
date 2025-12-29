@extends('layouts.app')

@section('title', 'Bienvenido - Coffee Nexus')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-amber-50 to-orange-100 overflow-hidden">
        <div class="absolute inset-0">
            <div
                class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0icmdiYSgyNTEsIDE5MSwgMzYsIDAuMSkiIHN0cm9rZS13aWR0aD0iMSIvPjwvcGF0dGVybj48L2RlZnM+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsbD0idXJsKCNncmlkKSIvPjwvc3ZnPg==')] opacity-40">
            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Contenido -->
                <div class="text-center lg:text-left" data-aos="fade-right">
                    <h1 class="font-display text-5xl md:text-7xl font-bold text-gray-900 mb-6">
                        Café de
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">
                            Excelencia
                        </span>
                    </h1>
                    <p class="text-xl text-gray-700 mb-8 leading-relaxed">
                        Experimenta el futuro del café con nuestro sistema de pedidos en tiempo real.
                        Observa cómo tu bebida favorita cobra vida.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('menu') }}"
                            class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white bg-gradient-to-r from-amber-600 to-orange-600 rounded-full overflow-hidden transition-all hover:shadow-2xl hover:scale-105">
                            <span class="relative z-10 flex items-center">
                                <i class="fas fa-coffee mr-2"></i>
                                Ver Menú
                            </span>
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-orange-600 to-amber-600 opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </a>
                        @guest
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-amber-700 bg-white border-2 border-amber-600 rounded-full hover:bg-amber-50 transition-all hover:shadow-lg hover:scale-105">
                                <i class="fas fa-user-plus mr-2"></i>
                                Registrarse
                            </a>
                        @endguest
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-8 mt-12 pt-8 border-t border-amber-300">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-amber-700">15+</div>
                            <div class="text-sm text-gray-600 mt-1">Bebidas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-amber-700">100%</div>
                            <div class="text-sm text-gray-600 mt-1">Natural</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-amber-700">24/7</div>
                            <div class="text-sm text-gray-600 mt-1">Disponible</div>
                        </div>
                    </div>
                </div>

                <!-- Imagen -->
                <div class="relative" data-aos="fade-left">
                    <div class="relative z-10">
                        <div
                            class="bg-white rounded-3xl shadow-2xl p-8 transform rotate-3 hover:rotate-0 transition-transform duration-500">
                            <div
                                class="aspect-square rounded-2xl bg-gradient-to-br from-amber-200 to-orange-200 flex items-center justify-center">
                                <i class="fas fa-mug-hot text-9xl text-amber-700"></i>
                            </div>
                        </div>
                    </div>
                    <!-- Decoración -->
                    <div
                        class="absolute -top-6 -right-6 w-32 h-32 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full opacity-20 blur-2xl">
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 w-40 h-40 bg-gradient-to-br from-orange-400 to-amber-500 rounded-full opacity-20 blur-2xl">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="font-display text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                    ¿Por qué Coffee Nexus?
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Tecnología de vanguardia al servicio del mejor café
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="group bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-bolt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Tiempo Real</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Observa el estado de tu pedido en vivo. Desde que lo ordenas hasta que está listo para recoger.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">100% Digital</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Ordena desde tu celular o computadora. Sin filas, sin esperas innecesarias.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-2"
                    data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Calidad Premium</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Granos seleccionados, baristas expertos y la mejor experiencia en cada taza.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-amber-600 to-orange-600 py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
            <h2 class="font-display text-4xl md:text-5xl font-bold text-white mb-6">
                ¿Listo para tu próximo café?
            </h2>
            <p class="text-xl text-amber-100 mb-8">
                Únete a miles de amantes del café que ya disfrutan de Coffee Nexus
            </p>
            <a href="{{ route('menu') }}"
                class="inline-flex items-center px-8 py-4 text-lg font-bold text-amber-700 bg-white rounded-full hover:bg-amber-50 transition-all hover:shadow-2xl hover:scale-105">
                <i class="fas fa-coffee mr-2"></i>
                Ordenar Ahora
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <script>
            AOS.init({
                duration: 800,
                once: true,
            });
        </script>
    @endpush
@endsection
