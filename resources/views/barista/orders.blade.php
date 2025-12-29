@extends('layouts.app')

@section('title', 'Órdenes - Barista')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold mb-8">Panel del Barista</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Pending Orders -->
                <div class="bg-white rounded-xl shadow">
                    <div class="p-6 border-b bg-yellow-50">
                        <h2 class="text-xl font-bold text-yellow-800">
                            <i class="fas fa-clock mr-2"></i>Pendientes ({{ $pending_orders->count() }})
                        </h2>
                    </div>
                    <div class="p-6 space-y-4 max-h-[600px] overflow-y-auto">
                        @foreach ($pending_orders as $order)
                            <div class="border-2 border-yellow-300 rounded-lg p-4 bg-yellow-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                                    </div>
                                    <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full">
                                        {{ $order->items->count() }} items
                                    </span>
                                </div>

                                <div class="space-y-2 mb-4">
                                    @foreach ($order->items as $item)
                                        <div class="flex justify-between text-sm">
                                            <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                                            @if ($item->size)
                                                <span class="text-gray-500">{{ $item->size }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <button onclick="updateOrderStatus({{ $order->id }}, 'preparing')"
                                    class="w-full py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition">
                                    <i class="fas fa-play mr-2"></i>Comenzar Preparación
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Preparing Orders -->
                <div class="bg-white rounded-xl shadow">
                    <div class="p-6 border-b bg-orange-50">
                        <h2 class="text-xl font-bold text-orange-800">
                            <i class="fas fa-fire mr-2"></i>En Preparación ({{ $preparing_orders->count() }})
                        </h2>
                    </div>
                    <div class="p-6 space-y-4 max-h-[600px] overflow-y-auto">
                        @foreach ($preparing_orders as $order)
                            <div class="border-2 border-orange-300 rounded-lg p-4 bg-orange-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                                        <p class="text-xs text-gray-500">Iniciado:
                                            {{ $order->preparing_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 mb-4">
                                    @foreach ($order->items as $item)
                                        <div class="flex justify-between text-sm">
                                            <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <button onclick="updateOrderStatus({{ $order->id }}, 'ready')"
                                    class="w-full py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-check mr-2"></i>Marcar como Listo
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Ready Orders -->
                <div class="bg-white rounded-xl shadow">
                    <div class="p-6 border-b bg-green-50">
                        <h2 class="text-xl font-bold text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>Listos ({{ $ready_orders->count() }})
                        </h2>
                    </div>
                    <div class="p-6 space-y-4 max-h-[600px] overflow-y-auto">
                        @foreach ($ready_orders as $order)
                            <div class="border-2 border-green-300 rounded-lg p-4 bg-green-50">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="font-bold text-lg">{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                                        <p class="text-xs text-gray-500">Listo: {{ $order->ready_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 mb-4">
                                    @foreach ($order->items as $item)
                                        <div class="flex justify-between text-sm">
                                            <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <button onclick="updateOrderStatus({{ $order->id }}, 'delivered')"
                                    class="w-full py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                    <i class="fas fa-hand-holding mr-2"></i>Marcar como Entregado
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function updateOrderStatus(orderId, status) {
                fetch(`/barista/orders/${orderId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status: status
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            }

            // WebSocket para actualizaciones en tiempo real
            window.Echo.channel('orders')
                .listen('.order.created', (e) => {
                    console.log('Nuevo pedido:', e.order);
                    // Reproducir sonido de notificación
                    new Audio('/sounds/notification.mp3').play();
                    location.reload();
                })
                .listen('.order.status.updated', (e) => {
                    console.log('Pedido actualizado:', e.order);
                    location.reload();
                });
        </script>
    @endpush
@endsection
