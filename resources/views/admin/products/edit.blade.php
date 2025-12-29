@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('admin.products.index') }}" class="text-amber-600 hover:text-amber-700">
                    <i class="fas fa-arrow-left mr-2"></i>Volver a productos
                </a>
            </div>

            <div class="bg-white rounded-xl shadow p-8">
                <h2 class="text-2xl font-bold mb-6">Editar Producto</h2>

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

                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre del Producto *
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                                required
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
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                                value="{{ old('price', $product->price) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <!-- Preparation Time -->
                        <div>
                            <label for="preparation_time" class="block text-sm font-medium text-gray-700 mb-2">
                                Tiempo de Preparación (minutos) *
                            </label>
                            <input type="number" name="preparation_time" id="preparation_time" min="1"
                                value="{{ old('preparation_time', $product->preparation_time) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">
                        </div>

                        <!-- Available -->
                        <div class="flex items-center">
                            <input type="checkbox" name="available" id="available" value="1"
                                {{ old('available', $product->available) ? 'checked' : '' }}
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
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <!-- Current Image Preview -->
                        @if ($product->image)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Imagen Actual
                                </label>
                                <div class="flex items-center gap-4">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="w-32 h-32 object-cover rounded-lg shadow">
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-600">
                                            Si subes una nueva imagen, reemplazará la actual.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- New Image -->
                        <div class="md:col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                {{ $product->image ? 'Cambiar Imagen' : 'Imagen del Producto' }}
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
                                @php
                                    $selectedSizes = old('sizes', $product->sizes ?? []);
                                @endphp
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Pequeño"
                                        {{ in_array('Pequeño', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Pequeño</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Mediano"
                                        {{ in_array('Mediano', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Mediano</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Grande"
                                        {{ in_array('Grande', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Grande</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Simple"
                                        {{ in_array('Simple', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Simple</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Doble"
                                        {{ in_array('Doble', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Doble</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Porción"
                                        {{ in_array('Porción', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Porción</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="sizes[]" value="Unidad"
                                        {{ in_array('Unidad', $selectedSizes) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Unidad</span>
                                </label>
                            </div>
                        </div>

                        <!-- Extras -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Extras Disponibles
                            </label>
                            <div class="space-y-2">
                                @php
                                    $selectedExtras = old('extras', $product->extras ?? []);
                                @endphp
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Leche entera"
                                        {{ in_array('Leche entera', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Leche entera</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Leche deslactosada"
                                        {{ in_array('Leche deslactosada', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Leche deslactosada</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Leche de almendras"
                                        {{ in_array('Leche de almendras', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Leche de almendras</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Azúcar"
                                        {{ in_array('Azúcar', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Azúcar</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Sin azúcar"
                                        {{ in_array('Sin azúcar', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Sin azúcar</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Canela"
                                        {{ in_array('Canela', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Canela</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Cacao"
                                        {{ in_array('Cacao', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Cacao</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Vainilla"
                                        {{ in_array('Vainilla', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Vainilla</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Caramelo"
                                        {{ in_array('Caramelo', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Caramelo</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Avellana"
                                        {{ in_array('Avellana', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Avellana</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Crema batida"
                                        {{ in_array('Crema batida', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Crema batida</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Chocolate extra"
                                        {{ in_array('Chocolate extra', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Chocolate extra</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Frutos rojos"
                                        {{ in_array('Frutos rojos', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Frutos rojos</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Helado"
                                        {{ in_array('Helado', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Helado</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Nueces"
                                        {{ in_array('Nueces', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Nueces</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Mantequilla"
                                        {{ in_array('Mantequilla', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Mantequilla</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Mermelada"
                                        {{ in_array('Mermelada', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Mermelada</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Extra queso"
                                        {{ in_array('Extra queso', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Extra queso</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Tomate"
                                        {{ in_array('Tomate', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Tomate</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="extras[]" value="Lechuga"
                                        {{ in_array('Lechuga', $selectedExtras) ? 'checked' : '' }}
                                        class="rounded text-amber-600">
                                    <span class="ml-2">Lechuga</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Información adicional -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <div class="flex">
                            <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
                            <div class="text-sm text-blue-700">
                                <p class="font-semibold mb-1">Información del producto:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Creado: {{ $product->created_at->format('d/m/Y H:i') }}</li>
                                    <li>Última actualización: {{ $product->updated_at->format('d/m/Y H:i') }}</li>
                                    <li>Slug: {{ $product->slug }}</li>
                                </ul>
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
                            <i class="fas fa-save mr-2"></i>Actualizar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
