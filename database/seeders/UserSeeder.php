<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@coffeenexus.com',
            'password' => Hash::make('admin123'),
            'role_id' => 1,
        ]);

        // Barista
        User::create([
            'name' => 'Carlos Barista',
            'email' => 'barista@coffeenexus.com',
            'password' => Hash::make('barista123'),
            'role_id' => 2,
        ]);

        // Cliente
        User::create([
            'name' => 'María Cliente',
            'email' => 'cliente@coffeenexus.com',
            'password' => Hash::make('cliente123'),
            'role_id' => 3,
        ]);
    }
}
