@extends('layouts.app')

@section('title', 'Detalle del Pedido')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-amber-50 to-orange-50 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('client.orders.index') }}" class="text-amber-600 hover:text-amber-700 font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Volver a mis pedidos
                </a>
            </div>

            <!-- Order Header -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $order->order_number }}</h1>
                        <p class="text-gray-600">Pedido realizado el {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <span
                        class="px-4 py-2 text-lg font-bold rounded-full
                    @if ($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status == 'preparing') bg-orange-100 text-orange-800
                    @elseif($order->status == 'ready') bg-green-100 text-green-800
                    @elseif($order->status == 'delivered') bg-purple-100 text-purple-800
                    @else bg-red-100 text-red-800 @endif">
                        @if ($order->status == 'pending')
                            🕐 Pendiente
                        @elseif($order->status == 'confirmed')
                            ✓ Confirmado
                        @elseif($order->status == 'preparing')
                            🔥 Preparando
                        @elseif($order->status == 'ready')
                            ✅ Listo para recoger
                        @elseif($order->status == 'delivered')
                            🎉 Entregado
                        @else
                            ❌ Cancelado
                        @endif
                    </span>
                </div>

                <!-- Progress Timeline -->
                <div class="relative">
                    <div class="absolute top-5 left-0 w-full h-1 bg-gray-200">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-orange-500 transition-all duration-500"
                            style="width: {{ $order->status == 'pending'
                                ? '0%'
                                : ($order->status == 'confirmed'
                                    ? '25%'
                                    : ($order->status == 'preparing'
                                        ? '50%'
                                        : ($order->status == 'ready'
                                            ? '75%'
                                            : '100%'))) }}">
                        </div>
                    </div>

                    <div class="relative flex justify-between">
                        <!-- Step 1 -->
                        <div class="flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full {{ $order->created_at ? 'bg-amber-500' : 'bg-gray-300' }} flex items-center justify-center text-white z-10">
                                <i class="fas fa-check"></i>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium">Creado</p>
                            @if ($order->created_at)
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</p>
                            @endif
                        </div>

                        <!-- Step 2 -->
                        <div class="flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full {{ $order->confirmed_at ? 'bg-blue-500' : 'bg-gray-300' }} flex items-center justify-center text-white z-10">
                                <i class="fas fa-check"></i>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium">Confirmado</p>
                            @if ($order->confirmed_at)
                                <p class="text-xs text-gray-500">{{ $order->confirmed_at->format('H:i') }}</p>
                            @endif
                        </div>

                        <!-- Step 3 -->
                        <div class="flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full {{ $order->preparing_at ? 'bg-orange-500' : 'bg-gray-300' }} flex items-center justify-center text-white z-10">
                                <i class="fas {{ $order->preparing_at ? 'fa-fire' : 'fa-clock' }}"></i>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium">Preparando</p>
                            @if ($order->preparing_at)
                                <p class="text-xs text-gray-500">{{ $order->preparing_at->format('H:i') }}</p>
                            @endif
                        </div>

                        <!-- Step 4 -->
                        <div class="flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full {{ $order->ready_at ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white z-10">
                                <i class="fas {{ $order->ready_at ? 'fa-check-circle' : 'fa-clock' }}"></i>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium">Listo</p>
                            @if ($order->ready_at)
                                <p class="text-xs text-gray-500">{{ $order->ready_at->format('H:i') }}</p>
                            @endif
                        </div>

                        <!-- Step 5 -->
                        <div class="flex flex-col items-center">
                            <div
                                class="w-10 h-10 rounded-full {{ $order->delivered_at ? 'bg-purple-500' : 'bg-gray-300' }} flex items-center justify-center text-white z-10">
                                <i class="fas {{ $order->delivered_at ? 'fa-hand-holding' : 'fa-clock' }}"></i>
                            </div>
                            <p class="text-xs mt-2 text-center font-medium">Entregado</p>
                            @if ($order->delivered_at)
                                <p class="text-xs text-gray-500">{{ $order->delivered_at->format('H:i') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
                <h2 class="text-2xl font-bold mb-6">Items del Pedido</h2>
                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                            <div class="w-16 h-16 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-coffee text-amber-600 text-2xl"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-lg">{{ $item->product->name }}</h3>
                                <p class="text-sm text-gray-600">Cantidad: {{ $item->quantity }}</p>
                                @if ($item->size)
                                    <p class="text-sm text-gray-500">Tamaño: {{ $item->size }}</p>
                                @endif
                                @if ($item->extras && count($item->extras) > 0)
                                    <p class="text-sm text-gray-500">Extras: {{ implode(', ', $item->extras) }}</p>
                                @endif
                                @if ($item->special_instructions)
                                    <p class="text-sm text-gray-500 italic">Nota: {{ $item->special_instructions }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">S/ {{ number_format($item->price, 2) }} c/u</p>
                                <p class="text-xl font-bold text-amber-600">S/
                                    {{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="border-t mt-6 pt-6">
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-gray-900">Total:</span>
                        <span class="text-3xl font-bold text-amber-600">S/ {{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            @if ($order->notes)
                <div class="bg-amber-50 border-l-4 border-amber-500 rounded-lg p-6">
                    <p class="font-bold text-amber-900 mb-2">
                        <i class="fas fa-comment-alt mr-2"></i>Notas del pedido:
                    </p>
                    <p class="text-amber-800">{{ $order->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            // Actualización en tiempo real
            @auth
            window.Echo.private('orders.user.{{ auth()->id() }}')
                .listen('.order.status.updated', (e) => {
                    if (e.order.id === {{ $order->id }}) {
                        console.log('Tu pedido fue actualizado:', e.order);

                        // Mostrar notificación
                        alert('¡Tu pedido cambió a: ' + e.order.status + '!');

                        // Recargar página
                        location.reload();
                    }
                });
            @endauth
        </script>
    @endpush
@endsection
