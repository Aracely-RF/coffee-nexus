@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('admin.products.index') }}" class="text-amber-600 hover:text-amber-700">
                    <i class="fas fa-arrow-left mr-2"></i>Volver a productos
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Nuevo Producto</h2>

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <div class="flex">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-1"></i>
                            <div>
                                <p class="font-bold text-red-800">Errores en el formulario:</p>
                                <ul class="text-sm text-red-700 mt-1 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Producto *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                Categoría *
                            </label>
                            <select name="category_id" id="category_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                                <option value="">Seleccionar categoría</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->icon }} {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                Precio (S/) *
                            </label>
                            <input type="number" name="price" id="price" step="0.01" min="0"
                                value="{{ old('price') }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <!-- Preparation Time -->
                        <div>
                            <label for="preparation_time" class="block text-sm font-medium text-gray-700 mb-2">
                                Tiempo de Preparación (minutos) *
                            </label>
                            <input type="number" name="preparation_time" id="preparation_time" min="1"
                                value="{{ old('preparation_time', 5) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <!-- Available -->
                        <div class="flex items-center">
                            <input type="checkbox" name="available" id="available" value="1"
                                {{ old('available', true) ? 'checked' : '' }}
                                class="h-4 w-4 text-amber-600 focus:ring-amber-500 border-gray-300 rounded">
                            <label for="available" class="ml-2 block text-sm text-gray-900">
                                Producto disponible
                            </label>
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                Descripción
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('description') }}</textarea>
                        </div>

                        <!-- Image -->
                        <div class="md:col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                Imagen del Producto
                            </label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                            <p class="mt-1 text-sm text-gray-500">Formatos: JPG, PNG. Máximo 2MB.</p>
                        </div>

                        <!-- Sizes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tamaños Disponibles
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Pequeño" class="rounded text-amber-600">
                                    <span class="ml-2">Pequeño</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Mediano" class="rounded text-amber-600"
                                        checked>
                                    <span class="ml-2">Mediano</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Grande" class="rounded text-amber-600">
                                    <span class="ml-2">Grande</span>
                                </label>
                            </div>
                        </div>

                        <!-- Extras -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Extras Disponibles
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Leche entera"
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Leche entera</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Leche deslactosada"
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Leche deslactosada</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Azúcar"
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Azúcar</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Sin azúcar"
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Sin azúcar</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-4 pt-6 border-t">
                        <a href="{{ route('admin.products.index') }}"
                            class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-amber-600 to-orange-600 text-white rounded-lg hover:shadow-lg transition">
                            <i class="fas fa-save mr-2"></i>Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
