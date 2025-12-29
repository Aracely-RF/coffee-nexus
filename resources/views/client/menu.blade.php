@extends('layouts.app')

@section('title', 'Menú - Coffee Nexus')

@section('content')
    <div class="bg-gradient-to-br from-amber-50 to-orange-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="font-display text-5xl font-bold text-gray-900 mb-4">Nuestro Menú</h1>
                <p class="text-xl text-gray-600">Descubre nuestras deliciosas opciones</p>
            </div>

            <!-- Search & Filters -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <form method="GET" action="{{ route('menu') }}" class="flex flex-col md:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Buscar productos..."
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Category Filter -->
                    <div class="w-full md:w-64">
                        <select name="category"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                            onchange="this.form.submit()">
                            <option value="">Todas las categorías</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition font-medium">
                        <i class="fas fa-filter mr-2"></i>Filtrar
                    </button>
                </form>
            </div>

            <!-- Categories Tabs -->
            <div class="flex gap-4 overflow-x-auto pb-4 mb-8">
                <a href="{{ route('menu') }}"
                    class="px-6 py-3 rounded-full {{ !request('category') ? 'bg-gradient-to-r from-amber-600 to-orange-600 text-white' : 'bg-white text-gray-700 hover:bg-amber-50' }} transition whitespace-nowrap">
                    Todos
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('menu', ['category' => $cat->id]) }}"
                        class="px-6 py-3 rounded-full {{ request('category') == $cat->id ? 'bg-gradient-to-r from-amber-600 to-orange-600 text-white' : 'bg-white text-gray-700 hover:bg-amber-50' }} transition whitespace-nowrap">
                        {{ $cat->icon }} {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Products Grid -->
            @if ($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                    @foreach ($products as $product)
                        <div
                            class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group">
                            <!-- Image -->
                            <div class="relative h-48 bg-gradient-to-br from-amber-100 to-orange-100 overflow-hidden">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-coffee text-6xl text-amber-600"></i>
                                    </div>
                                @endif

                                <!-- Badge -->
                                <div class="absolute top-4 right-4">
                                    @if ($product->available)
                                        <span
                                            class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">Disponible</span>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full">Agotado</span>
                                    @endif
                                </div>

                                <!-- Category -->
                                <div class="absolute bottom-4 left-4">
                                    <span
                                        class="px-3 py-1 bg-white/90 backdrop-blur-sm text-amber-700 text-xs font-semibold rounded-full">
                                        {{ $product->category->icon }} {{ $product->category->name }}
                                    </span>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="font-display text-xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>

                                <!-- Info -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center text-gray-500 text-sm">
                                        <i class="fas fa-clock mr-2"></i>
                                        {{ $product->preparation_time }} min
                                    </div>
                                    <div class="text-2xl font-bold text-amber-600">
                                        S/ {{ number_format($product->price, 2) }}
                                    </div>
                                </div>

                                <!-- Button -->
                                <button onclick="openProductModal({{ $product->id }})"
                                    class="w-full py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition font-medium {{ !$product->available ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ !$product->available ? 'disabled' : '' }}>
                                    <i class="fas fa-cart-plus mr-2"></i>
                                    {{ $product->available ? 'Agregar al pedido' : 'No disponible' }}
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-20">
                    <i class="fas fa-coffee text-6xl text-gray-400 mb-4"></i>
                    <p class="text-xl text-gray-600">No se encontraron productos</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal de Producto -->
    <div id="productModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900 opacity-75" onclick="closeProductModal()"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8">
                <button onclick="closeProductModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-2xl"></i>
                </button>

                <div id="modalContent">
                    <!-- Contenido dinámico -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Carrito -->
    <div id="cartModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-gray-900 opacity-75" onclick="closeCartModal()"></div>

            <div class="relative bg-white rounded-2xl shadow-2xl max-w-3xl w-full p-8 max-h-[90vh] overflow-y-auto">
                <button onclick="closeCartModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-10">
                    <i class="fas fa-times text-2xl"></i>
                </button>

                <h2 class="font-display text-3xl font-bold mb-6">Tu Carrito</h2>

                <div id="cartItems" class="space-y-4 mb-6">
                    <!-- Items del carrito -->
                </div>

                <div class="border-t pt-6">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-2xl font-bold">Total:</span>
                        <span id="cartTotal" class="text-3xl font-bold text-amber-600">S/ 0.00</span>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Notas adicionales (opcional)
                        </label>
                        <textarea id="orderNotes" rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500"
                            placeholder="Ej: Sin azúcar, menos hielo..."></textarea>
                    </div>

                    <button onclick="confirmOrder()"
                        class="w-full py-4 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition font-bold text-lg">
                        <i class="fas fa-check mr-2"></i>Confirmar Pedido
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let products = @json($products->items());

            // Actualizar contador del carrito al cargar
            updateCartCount();

            function openProductModal(productId) {
                const product = products.find(p => p.id === productId);
                if (!product) return;

                const sizes = product.sizes ? JSON.parse(product.sizes) : [];
                const extras = product.extras ? JSON.parse(product.extras) : [];

                const modalContent = `
        <div class="flex gap-6">
            <div class="w-48 h-48 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-coffee text-6xl text-amber-600"></i>
            </div>
            <div class="flex-1">
                <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-semibold">
                    ${product.category.icon} ${product.category.name}
                </span>
                <h2 class="font-display text-3xl font-bold mt-3 mb-2">${product.name}</h2>
                <p class="text-gray-600 mb-4">${product.description}</p>
                <p class="text-3xl font-bold text-amber-600 mb-6">S/ ${parseFloat(product.price).toFixed(2)}</p>
                
                ${sizes.length > 0 ? `
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tamaño:</label>
                                <select id="productSize" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    ${sizes.map(size => `<option value="${size}">${size}</option>`).join('')}
                                </select>
                            </div>
                        ` : ''}
                
                ${extras.length > 0 ? `
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Extras:</label>
                                <div class="space-y-2">
                                    ${extras.map((extra, index) => `
                                <label class="flex items-center">
                                    <input type="checkbox" value="${extra}" class="product-extra mr-2 rounded text-amber-600">
                                    <span class="text-sm">${extra}</span>
                                </label>
                            `).join('')}
                                </div>
                            </div>
                        ` : ''}
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cantidad:</label>
                    <div class="flex items-center gap-4">
                        <button onclick="changeQuantity(-1)" class="w-10 h-10 bg-gray-200 rounded-lg hover:bg-gray-300">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span id="quantity" class="text-2xl font-bold">1</span>
                        <button onclick="changeQuantity(1)" class="w-10 h-10 bg-gray-200 rounded-lg hover:bg-gray-300">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                
                <button onclick="addToCart(${product.id})" class="w-full py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition font-bold">
                    <i class="fas fa-cart-plus mr-2"></i>Agregar al Carrito
                </button>
            </div>
        </div>
    `;

                document.getElementById('modalContent').innerHTML = modalContent;
                document.getElementById('productModal').classList.remove('hidden');
            }

            function closeProductModal() {
                document.getElementById('productModal').classList.add('hidden');
            }

            let currentQuantity = 1;

            function changeQuantity(delta) {
                currentQuantity = Math.max(1, currentQuantity + delta);
                document.getElementById('quantity').textContent = currentQuantity;
            }

            function addToCart(productId) {
                const product = products.find(p => p.id === productId);
                const size = document.getElementById('productSize')?.value || null;
                const extrasCheckboxes = document.querySelectorAll('.product-extra:checked');
                const extras = Array.from(extrasCheckboxes).map(cb => cb.value);

                const cartItem = {
                    product: product,
                    quantity: currentQuantity,
                    size: size,
                    extras: extras,
                    subtotal: product.price * currentQuantity
                };

                cart.push(cartItem);
                localStorage.setItem('cart', JSON.stringify(cart));

                closeProductModal();
                updateCartCount();

                // Mostrar notificación
                alert('✅ Producto agregado al carrito');
            }

            function updateCartCount() {
                const count = cart.length;
                document.getElementById('cart-count').textContent = count;
                document.getElementById('floating-cart').style.display = count > 0 ? 'block' : 'none';
            }

            function openCartModal() {
                if (cart.length === 0) {
                    alert('Tu carrito está vacío');
                    return;
                }

                let cartHTML = '';
                let total = 0;

                cart.forEach((item, index) => {
                    total += parseFloat(item.subtotal);
                    cartHTML += `
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                <div class="w-16 h-16 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-coffee text-amber-600 text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold">${item.product.name}</h3>
                    <p class="text-sm text-gray-600">Cantidad: ${item.quantity}</p>
                    ${item.size ? `<p class="text-sm text-gray-500">Tamaño: ${item.size}</p>` : ''}
                    ${item.extras.length > 0 ? `<p class="text-sm text-gray-500">Extras: ${item.extras.join(', ')}</p>` : ''}
                </div>
                <div class="text-right">
                    <p class="font-bold text-lg text-amber-600">S/ ${parseFloat(item.subtotal).toFixed(2)}</p>
                    <button onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700 text-sm mt-1">
                        <i class="fas fa-trash mr-1"></i>Eliminar
                    </button>
                </div>
            </div>
        `;
                });

                document.getElementById('cartItems').innerHTML = cartHTML;
                document.getElementById('cartTotal').textContent = 'S/ ' + total.toFixed(2);
                document.getElementById('cartModal').classList.remove('hidden');
            }

            function closeCartModal() {
                document.getElementById('cartModal').classList.add('hidden');
            }

            function removeFromCart(index) {
                cart.splice(index, 1);
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();

                if (cart.length === 0) {
                    closeCartModal();
                } else {
                    openCartModal();
                }
            }

            function confirmOrder() {
                if (cart.length === 0) return;

                const notes = document.getElementById('orderNotes').value;

                const orderData = {
                    items: cart.map(item => ({
                        product_id: item.product.id,
                        quantity: item.quantity,
                        size: item.size,
                        extras: item.extras
                    })),
                    notes: notes
                };

                // Enviar pedido
                fetch('/my-orders', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(orderData)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ¡Pedido creado exitosamente! Número: ' + data.order_number);

                            // Limpiar carrito
                            cart = [];
                            localStorage.removeItem('cart');
                            updateCartCount();
                            closeCartModal();

                            // Redirigir a mis pedidos
                            window.location.href = '/my-orders';
                        } else {
                            alert('❌ Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ Error al crear el pedido');
                    });
            }
        </script>
    @endpush
    <!-- Floating Cart Button -->
    <div id="floating-cart" class="fixed bottom-8 right-8 z-50" style="display: none;">
        <button onclick="openCartModal()"
            class="flex items-center gap-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white px-6 py-4 rounded-full shadow-2xl hover:shadow-3xl transition-all hover:scale-110">
            <i class="fas fa-shopping-cart text-xl"></i>
            <span class="font-bold">Ver Carrito</span>
            <span id="cart-count" class="bg-white text-amber-600 px-3 py-1 rounded-full text-sm font-bold">0</span>
        </button>
    </div>

    @push('scripts')
        <script>
            let cart = [];

            function openProductModal(productId) {
                // Aquí implementarías un modal para agregar al carrito con opciones
                alert('Producto agregado al carrito. ID: ' + productId);
                addToCart(productId);
            }

            function addToCart(productId) {
                cart.push(productId);
                updateCartCount();
            }

            function updateCartCount() {
                const count = cart.length;
                document.getElementById('cart-count').textContent = count;
                document.getElementById('floating-cart').style.display = count > 0 ? 'block' : 'none';
            }

            function openCartModal() {
                alert('Abrir modal de carrito. Items: ' + cart.length);
            }
        </script>
    @endpush
@endsection
