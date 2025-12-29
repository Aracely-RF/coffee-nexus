<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Cafés Calientes
            [
                'category_id' => 1,
                'name' => 'Espresso',
                'slug' => Str::slug('Espresso'),
                'description' => 'Café intenso y aromático',
                'image' => 'espresso.jpg',
                'price' => 5.50,
                'preparation_time' => 3,
                'available' => true,
                'sizes' => json_encode(['Simple', 'Doble']),
                'extras' => json_encode(['Azúcar', 'Sin azúcar']),
            ],
            [
                'category_id' => 1,
                'name' => 'Cappuccino',
                'slug' => Str::slug('Cappuccino'),
                'description' => 'Espresso con leche espumada',
                'image' => 'cappuccino.jpg',
                'price' => 8.00,
                'preparation_time' => 5,
                'available' => true,
                'sizes' => json_encode(['Pequeño', 'Mediano', 'Grande']),
                'extras' => json_encode(['Leche entera', 'Leche deslactosada', 'Leche de almendras', 'Canela', 'Cacao']),
            ],
            [
                'category_id' => 1,
                'name' => 'Latte',
                'slug' => Str::slug('Latte'),
                'description' => 'Café con leche suave y cremoso',
                'image' => 'latte.jpg',
                'price' => 8.50,
                'preparation_time' => 5,
                'available' => true,
                'sizes' => json_encode(['Pequeño', 'Mediano', 'Grande']),
                'extras' => json_encode(['Vainilla', 'Caramelo', 'Avellana', 'Canela']),
            ],
            [
                'category_id' => 1,
                'name' => 'Americano',
                'slug' => Str::slug('Americano'),
                'description' => 'Espresso con agua caliente',
                'image' => 'americano.jpg',
                'price' => 6.00,
                'preparation_time' => 4,
                'available' => true,
                'sizes' => json_encode(['Pequeño', 'Mediano', 'Grande']),
                'extras' => json_encode(['Azúcar', 'Sin azúcar']),
            ],
            [
                'category_id' => 1,
                'name' => 'Mocha',
                'slug' => Str::slug('Mocha'),
                'description' => 'Café con chocolate y crema',
                'image' => 'mocha.jpg',
                'price' => 9.50,
                'preparation_time' => 6,
                'available' => true,
                'sizes' => json_encode(['Pequeño', 'Mediano', 'Grande']),
                'extras' => json_encode(['Crema batida', 'Chocolate extra', 'Sin azúcar']),
            ],

            // Cafés Fríos
            [
                'category_id' => 2,
                'name' => 'Iced Latte',
                'slug' => Str::slug('Iced Latte'),
                'description' => 'Latte con hielo refrescante',
                'image' => 'iced-latte.jpg',
                'price' => 9.00,
                'preparation_time' => 5,
                'available' => true,
                'sizes' => json_encode(['Mediano', 'Grande']),
                'extras' => json_encode(['Vainilla', 'Caramelo', 'Avellana']),
            ],
            [
                'category_id' => 2,
                'name' => 'Frappé',
                'slug' => Str::slug('Frappé'),
                'description' => 'Bebida helada batida',
                'image' => 'frappe.jpg',
                'price' => 10.00,
                'preparation_time' => 6,
                'available' => true,
                'sizes' => json_encode(['Mediano', 'Grande']),
                'extras' => json_encode(['Crema batida', 'Caramelo', 'Chocolate']),
            ],
            [
                'category_id' => 2,
                'name' => 'Cold Brew',
                'slug' => Str::slug('Cold Brew'),
                'description' => 'Café filtrado en frío',
                'image' => 'cold-brew.jpg',
                'price' => 9.50,
                'preparation_time' => 4,
                'available' => true,
                'sizes' => json_encode(['Mediano', 'Grande']),
                'extras' => json_encode(['Leche', 'Sin azúcar']),
            ],

            // Postres
            [
                'category_id' => 3,
                'name' => 'Cheesecake',
                'slug' => Str::slug('Cheesecake'),
                'description' => 'Tarta de queso cremosa',
                'image' => 'cheesecake.jpg',
                'price' => 12.00,
                'preparation_time' => 2,
                'available' => true,
                'sizes' => json_encode(['Porción']),
                'extras' => json_encode(['Frutos rojos', 'Caramelo']),
            ],
            [
                'category_id' => 3,
                'name' => 'Brownie',
                'slug' => Str::slug('Brownie'),
                'description' => 'Brownie de chocolate',
                'image' => 'brownie.jpg',
                'price' => 8.00,
                'preparation_time' => 2,
                'available' => true,
                'sizes' => json_encode(['Porción']),
                'extras' => json_encode(['Helado', 'Nueces']),
            ],

            // Snacks
            [
                'category_id' => 4,
                'name' => 'Croissant',
                'slug' => Str::slug('Croissant'),
                'description' => 'Croissant francés mantequilloso',
                'image' => 'croissant.jpg',
                'price' => 6.50,
                'preparation_time' => 3,
                'available' => true,
                'sizes' => json_encode(['Unidad']),
                'extras' => json_encode(['Mantequilla', 'Mermelada']),
            ],
            [
                'category_id' => 4,
                'name' => 'Sandwich',
                'slug' => Str::slug('Sandwich'),
                'description' => 'Sandwich de jamón y queso',
                'image' => 'sandwich.jpg',
                'price' => 10.00,
                'preparation_time' => 5,
                'available' => true,
                'sizes' => json_encode(['Unidad']),
                'extras' => json_encode(['Extra queso', 'Tomate', 'Lechuga']),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
