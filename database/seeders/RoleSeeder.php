<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles si no existen
        $roles = ['admin', 'cliente', 'visitante'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Crear usuario administrador si no existe
        $admin = User::firstOrCreate(
            ['email' => 'admin@tiendajoyeria.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
            ]
        );

        // Asignar rol admin
        $admin->assignRole('admin');

        echo "✅ Roles creados y usuario administrador asignado correctamente.\n";
    }
}
