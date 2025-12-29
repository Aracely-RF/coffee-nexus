@extends('layouts.app')

@section('title', 'Detalle de Pedido')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('admin.orders.index') }}" class="text-amber-600 hover:text-amber-700">
                    <i class="fas fa-arrow-left mr-2"></i>Volver a pedidos
                </a>
            </div>

            <!-- Order Header -->
            <div class="bg-white rounded-xl shadow p-8 mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $order->order_number }}</h1>
                        <p class="text-gray-600">Creado: {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    <span
                        class="px-4 py-2 inline-flex text-sm font-semibold rounded-full
                    @if ($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                    @elseif($order->status == 'preparing') bg-orange-100 text-orange-800
                    @elseif($order->status == 'ready') bg-green-100 text-green-800
                    @elseif($order->status == 'delivered') bg-purple-100 text-purple-800
                    @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <!-- Timeline -->
                <div class="border-l-4 border-amber-500 pl-6 space-y-4">
                    @if ($order->created_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 -ml-10 bg-amber-500 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-plus text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold">Pedido Creado</p>
                                <p class="text-sm text-gray-600">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($order->confirmed_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 -ml-10 bg-blue-500 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold">Confirmado</p>
                                <p class="text-sm text-gray-600">{{ $order->confirmed_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($order->preparing_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 -ml-10 bg-orange-500 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-fire text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold">En Preparación</p>
                                <p class="text-sm text-gray-600">{{ $order->preparing_at->format('d/m/Y H:i:s') }}</p>
                                @if ($order->barista)
                                    <p class="text-xs text-gray-500">Barista: {{ $order->barista->name }}</p>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($order->ready_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 -ml-10 bg-green-500 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-check-circle text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold">Listo</p>
                                <p class="text-sm text-gray-600">{{ $order->ready_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($order->delivered_at)
                        <div class="flex items-start">
                            <div
                                class="w-8 h-8 -ml-10 bg-purple-500 rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-hand-holding text-xs"></i>
                            </div>
                            <div class="ml-4">
                                <p class="font-bold">Entregado</p>
                                <p class="text-sm text-gray-600">{{ $order->delivered_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Info -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-bold mb-4">Información del Cliente</h2>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-user text-gray-400 w-6"></i>
                            <span class="ml-3">{{ $order->user->name }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-gray-400 w-6"></i>
                            <span class="ml-3">{{ $order->user->email }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-xl font-bold mb-4">Resumen</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Items:</span>
                            <span class="font-bold">{{ $order->items->count() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal:</span>
                            <span class="font-bold">S/ {{ number_format($order->total, 2) }}</span>
                        </div>
                        <div class="border-t pt-3 flex justify-between">
                            <span class="text-lg font-bold">Total:</span>
                            <span class="text-2xl font-bold text-amber-600">S/ {{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-white rounded-xl shadow p-6 mt-6">
                <h2 class="text-xl font-bold mb-6">Items del Pedido</h2>
                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-amber-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-coffee text-amber-600 text-2xl"></i>
                                </div>
                                <div>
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
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600">S/ {{ number_format($item->price, 2) }} c/u</p>
                                <p class="text-xl font-bold text-amber-600">S/
                                    {{ number_format($item->price * $item->quantity, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Logs -->
            @if ($order->statusLogs->count() > 0)
                <div class="bg-white rounded-xl shadow p-6 mt-6">
                    <h2 class="text-xl font-bold mb-6">Historial de Estados</h2>
                    <div class="space-y-3">
                        @foreach ($order->statusLogs as $log)
                            <div class="flex items-start gap-4 p-3 bg-gray-50 rounded-lg">
                                <div
                                    class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-exchange-alt text-amber-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium">
                                        De <span class="text-red-600">{{ $log->previous_status }}</span>
                                        a <span class="text-green-600">{{ $log->new_status }}</span>
                                    </p>
                                    @if ($log->user)
                                        <p class="text-sm text-gray-600">Por: {{ $log->user->name }}</p>
                                    @endif
                                    <p class="text-xs text-gray-500">{{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                                    @if ($log->notes)
                                        <p class="text-sm text-gray-600 mt-1 italic">{{ $log->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
