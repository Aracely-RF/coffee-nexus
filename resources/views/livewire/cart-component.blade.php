<div>
    <!-- Cart Button -->
    @if (count($cart) > 0)
        <button wire:click="$set('showCart', true)"
            class="fixed bottom-8 right-8 z-50 flex items-center gap-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white px-6 py-4 rounded-full shadow-2xl hover:shadow-3xl transition-all hover:scale-110">
            <i class="fas fa-shopping-cart text-xl"></i>
            <span class="font-bold">Ver Carrito</span>
            <span class="bg-white text-amber-600 px-3 py-1 rounded-full text-sm font-bold">{{ count($cart) }}</span>
        </button>
    @endif

    <!-- Cart Modal -->
    @if ($showCart)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-900 opacity-75" wire:click="$set('showCart', false)"></div>

                <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8">
                    <button wire:click="$set('showCart', false)"
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-2xl"></i>
                    </button>

                    <h2 class="font-display text-3xl font-bold mb-6">Tu Carrito</h2>

                    @if (count($cart) > 0)
                        <div class="space-y-4 mb-6">
                            @foreach ($cart as $index => $item)
                                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-1">
                                        <h3 class="font-bold">{{ $item['product']->name }}</h3>
                                        <p class="text-sm text-gray-600">Cantidad: {{ $item['quantity'] }}</p>
                                        @if ($item['size'])
                                            <p class="text-sm text-gray-600">Tamaño: {{ $item['size'] }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-lg text-amber-600">S/
                                            {{ number_format($item['product']->price * $item['quantity'], 2) }}</p>
                                        <button wire:click="removeFromCart({{ $index }})"
                                            class="text-red-500 hover:text-red-700 text-sm">
                                            <i class="fas fa-trash mr-1"></i>Eliminar
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t pt-4 mb-6">
                            <div class="flex justify-between items-center text-xl font-bold">
                                <span>Total:</span>
                                <span class="text-amber-600">S/ {{ number_format($this->getTotal(), 2) }}</span>
                            </div>
                        </div>

                        <button
                            class="w-full py-4 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition font-bold text-lg">
                            <i class="fas fa-check mr-2"></i>Confirmar Pedido
                        </button>
                    @else
                        <p class="text-center text-gray-500 py-8">Tu carrito está vacío</p>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
