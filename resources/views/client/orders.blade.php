@extends('layouts.app')

@section('title', 'Mis Pedidos')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="font-display text-4xl font-bold text-gray-900 mb-2">Mis Pedidos</h1>
                <p class="text-gray-600">Historial y seguimiento de tus pedidos</p>
            </div>

            @if ($orders->count() > 0)
                <div class="space-y-6">
                    @foreach ($orders as $order)
                        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                            <!-- Header del pedido -->
                            <div class="bg-gradient-to-r from-amber-600 to-orange-600 p-6 text-white">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h2 class="text-2xl font-bold mb-2">{{ $order->order_number }}</h2>
                                        <p class="text-amber-100">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <span
                                        class="px-4 py-2 bg-white rounded-full text-sm font-bold
                                    @if ($order->status == 'pending') text-yellow-700
                                    @elseif($order->status == 'confirmed') text-blue-700
                                    @elseif($order->status == 'preparing') text-orange-700
                                    @elseif($order->status == 'ready') text-green-700
                                    @elseif($order->status == 'delivered') text-purple-700
                                    @else text-red-700 @endif">
                                        @if ($order->status == 'pending')
                                            🕐 Pendiente
                                        @elseif($order->status == 'confirmed')
                                            ✓ Confirmado
                                        @elseif($order->status == 'preparing')
                                            🔥 Preparando
                                        @elseif($order->status == 'ready')
                                            ✓ Listo
                                        @elseif($order->status == 'delivered')
                                            🎉 Entregado
                                        @else
                                            ❌ Cancelado
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Body del pedido -->
                            <div class="p-6">
                                <!-- Items -->
                                <div class="space-y-4 mb-6">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                                            <div
                                                class="w-16 h-16 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-coffee text-amber-600 text-2xl"></i>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="font-bold text-lg">{{ $item->product->name }}</h3>
                                                <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                                                @if ($item->size)
                                                    <p class="text-sm text-gray-500">Tamaño: {{ $item->size }}</p>
                                                @endif
                                                @if ($item->extras && count($item->extras) > 0)
                                                    <p class="text-sm text-gray-500">Extras:
                                                        {{ implode(', ', $item->extras) }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <p class="text-xl font-bold text-amber-600">S/
                                                    {{ number_format($item->price * $item->quantity, 2) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Footer -->
                                <div class="flex justify-between items-center pt-4 border-t">
                                    <div>
                                        <p class="text-gray-600">Total del pedido</p>
                                        <p class="text-3xl font-bold text-amber-600">S/
                                            {{ number_format($order->total, 2) }}</p>
                                    </div>
                                    <a href="{{ route('client.orders.show', $order) }}"
                                        class="px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition">
                                        <i class="fas fa-eye mr-2"></i>Ver Detalle
                                    </a>
                                </div>

                                <!-- Tracking en tiempo real -->
                                @if (in_array($order->status, ['pending', 'confirmed', 'preparing', 'ready']))
                                    <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded"
                                        id="order-{{ $order->id }}">
                                        <p class="text-blue-800 font-medium">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Este pedido se actualizará automáticamente en tiempo real
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $orders->links() }}
                </div>
            @else
                <!-- Empty state -->
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-receipt text-gray-400 text-4xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">No tienes pedidos</h2>
                    <p class="text-gray-600 mb-6">¡Es hora de ordenar algo delicioso!</p>
                    <a href="{{ route('menu') }}"
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-full hover:shadow-lg transition font-bold">
                        <i class="fas fa-coffee mr-2"></i>Ver Menú
                    </a>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            // WebSocket para actualizar pedidos en tiempo real
            @auth
            window.Echo.private('orders.user.{{ auth()->id() }}')
                .listen('.order.status.updated', (e) => {
                    console.log('Estado del pedido actualizado:', e.order);

                    // Recargar la página para mostrar cambios
                    location.reload();

                    // O podrías actualizar el DOM sin recargar (más avanzado)
                    // const orderCard = document.getElementById(`order-${e.order.id}`);
                    // if (orderCard) {
                    //     orderCard.style.backgroundColor = '#dcfce7';
                    //     setTimeout(() => location.reload(), 1000);
                    // }
                });
            @endauth
        </script>
    @endpush
@endsection
