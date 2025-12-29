@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Administrativo</h1>
                <p class="text-gray-600">Bienvenido, {{ auth()->user()->name }}</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Orders -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Total Pedidos</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Pending Orders -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Pendientes</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ $stats['pending_orders'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Preparing -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">En Preparación</p>
                            <p class="text-3xl font-bold text-orange-600">{{ $stats['preparing_orders'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-fire text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Revenue -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Ingresos</p>
                            <p class="text-3xl font-bold text-green-600">S/ {{ number_format($stats['total_revenue'], 2) }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders & Top Products -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Orders -->
                <div class="bg-white rounded-xl shadow">
                    <div class="p-6 border-b">
                        <h2 class="text-xl font-bold">Pedidos Recientes</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach ($recent_orders as $order)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-bold">{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->user->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-amber-600">S/ {{ number_format($order->total, 2) }}</p>
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                        @if ($order->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status == 'preparing') bg-orange-100 text-orange-800
                                        @elseif($order->status == 'ready') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Top Products -->
                <div class="bg-white rounded-xl shadow">
                    <div class="p-6 border-b">
                        <h2 class="text-xl font-bold">Productos Más Vendidos</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach ($top_products as $product)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-coffee text-amber-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold">{{ $product->name }}</p>
                                            <p class="text-sm text-gray-600">{{ $product->total_sold }} vendidos</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-amber-600 h-2 rounded-full"
                                                style="width: {{ min(($product->total_sold / $top_products->first()->total_sold) * 100, 100) }}%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
