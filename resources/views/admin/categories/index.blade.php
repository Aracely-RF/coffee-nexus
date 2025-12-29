@extends('layouts.app')

@section('title', 'Gestión de Categorías')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Gestión de Categorías</h1>
                <a href="{{ route('admin.categories.create') }}"
                    class="px-6 py-3 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition">
                    <i class="fas fa-plus mr-2"></i>Nueva Categoría
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <p class="text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($categories as $category)
                    <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-16 h-16 bg-gradient-to-br from-amber-100 to-orange-100 rounded-xl flex items-center justify-center text-3xl">
                                    {{ $category->icon }}
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $category->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $category->products_count }} productos</p>
                                </div>
                            </div>
                            @if ($category->active)
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Activa</span>
                            @else
                                <span
                                    class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">Inactiva</span>
                            @endif
                        </div>

                        <p class="text-gray-600 mb-4">{{ $category->description }}</p>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}"
                                class="flex-1 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-center">
                                <i class="fas fa-edit mr-2"></i>Editar
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Estás seguro?')"
                                    class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    <i class="fas fa-trash mr-2"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
@endsection
