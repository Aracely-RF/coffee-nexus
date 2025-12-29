<nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ mobileOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-amber-600 to-amber-800 rounded-full flex items-center justify-center">
                        <i class="fas fa-coffee text-white text-xl"></i>
                    </div>
                    <span class="font-display text-2xl font-bold text-gray-900">Coffee Nexus</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                @auth
                    @if (auth()->user()->isClient())
                        <a href="{{ route('menu') }}" class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-coffee mr-2"></i>Menú
                        </a>
                        <a href="{{ route('client.orders.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-receipt mr-2"></i>Mis Pedidos
                        </a>
                    @endif

                    @if (auth()->user()->isBarista())
                        <a href="{{ route('barista.orders') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-tasks mr-2"></i>Pedidos
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-chart-line mr-2"></i>Dashboard
                        </a>
                        <a href="{{ route('admin.products.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-box mr-2"></i>Productos
                        </a>
                        <a href="{{ route('admin.categories.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-folder mr-2"></i>Categorías
                        </a>
                        <a href="{{ route('admin.orders.index') }}"
                            class="text-gray-700 hover:text-amber-600 transition font-medium">
                            <i class="fas fa-shopping-cart mr-2"></i>Pedidos
                        </a>
                    @endif

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="flex items-center space-x-2 text-gray-700 hover:text-amber-600 transition">
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-amber-500 to-amber-700 rounded-full flex items-center justify-center text-white font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform scale-95"
                            x-transition:enter-end="opacity-100 transform scale-100"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50">
                            <div class="px-4 py-2 border-b">
                                <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    <span class="inline-block px-2 py-1 bg-amber-100 text-amber-800 rounded-full text-xs">
                                        {{ auth()->user()->role->name }}
                                    </span>
                                </p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('menu') }}" class="text-gray-700 hover:text-amber-600 transition font-medium">
                        <i class="fas fa-coffee mr-2"></i>Menú
                    </a>
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-amber-600 transition font-medium">
                        <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}"
                        class="bg-gradient-to-r from-amber-600 to-amber-700 text-white px-6 py-2 rounded-full hover:shadow-lg transition font-medium">
                        <i class="fas fa-user-plus mr-2"></i>Registrarse
                    </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileOpen = !mobileOpen" class="text-gray-700 hover:text-amber-600">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 transform -translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0" class="md:hidden bg-white border-t">
        <div class="px-4 pt-2 pb-4 space-y-2">
            @auth
                @if (auth()->user()->isClient())
                    <a href="{{ route('menu') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                        <i class="fas fa-coffee mr-2"></i>Menú
                    </a>
                    <a href="{{ route('client.orders.index') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                        <i class="fas fa-receipt mr-2"></i>Mis Pedidos
                    </a>
                @endif

                @if (auth()->user()->isBarista())
                    <a href="{{ route('barista.orders') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                        <i class="fas fa-tasks mr-2"></i>Pedidos
                    </a>
                @endif

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                        <i class="fas fa-box mr-2"></i>Productos
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                    </button>
                </form>
            @else
                <a href="{{ route('menu') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                    <i class="fas fa-coffee mr-2"></i>Menú
                </a>
                <a href="{{ route('login') }}" class="block px-4 py-2 text-gray-700 hover:bg-amber-50 rounded-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
                </a>
                <a href="{{ route('register') }}"
                    class="block px-4 py-2 text-amber-600 hover:bg-amber-50 rounded-lg font-medium">
                    <i class="fas fa-user-plus mr-2"></i>Registrarse
                </a>
            @endauth
        </div>
    </div>
</nav>
