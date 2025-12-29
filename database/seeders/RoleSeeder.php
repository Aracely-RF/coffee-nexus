<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrador del sistema'],
            ['name' => 'barista', 'description' => 'Barista preparador de pedidos'],
            ['name' => 'client', 'description' => 'Cliente del sistema'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
