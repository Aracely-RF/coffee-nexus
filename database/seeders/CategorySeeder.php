<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cafés Calientes',
                'slug' => Str::slug('Cafés Calientes'),
                'description' => 'Nuestras especialidades de café caliente',
                'icon' => '☕',
                'active' => true,
            ],
            [
                'name' => 'Cafés Fríos',
                'slug' => Str::slug('Cafés Fríos'),
                'description' => 'Bebidas frías refrescantes',
                'icon' => '🧊',
                'active' => true,
            ],
            [
                'name' => 'Postres',
                'slug' => Str::slug('Postres'),
                'description' => 'Deliciosos postres artesanales',
                'icon' => '🍰',
                'active' => true,
            ],
            [
                'name' => 'Snacks',
                'slug' => Str::slug('Snacks'),
                'description' => 'Bocadillos perfectos para acompañar',
                'icon' => '🥐',
                'active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
