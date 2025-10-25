<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Crear roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $clienteRole = Role::firstOrCreate(['name' => 'cliente']);
        $visitanteRole = Role::firstOrCreate(['name' => 'visitante']);

        // 2️⃣ Crear usuario administrador
        $admin = User::firstOrCreate(
            ['email' => 'admin@tiendajoyeria.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->assignRole($adminRole);

        // 3️⃣ Crear categorías
        $categorias = [
            'Anillos',
            'Collares',
            'Pulseras',
            'Aretes'
        ];

        foreach ($categorias as $nombre) {
            Category::firstOrCreate(['name' => $nombre]);
        }

        // 4️⃣ Crear productos de ejemplo
        $productos = [
            ['name' => 'Anillo de Plata', 'description' => 'Hecho a mano.', 'price' => 120, 'stock' => 10, 'category_id' => 1],
            ['name' => 'Collar Dorado', 'description' => 'Chapado en oro.', 'price' => 220, 'stock' => 5, 'category_id' => 2],
            ['name' => 'Pulsera de Cuarzo', 'description' => 'Con piedras naturales.', 'price' => 80, 'stock' => 15, 'category_id' => 3],
        ];

        foreach ($productos as $p) {
            Product::firstOrCreate($p);
        }

        echo "✅ Roles, usuario admin, categorías y productos creados correctamente.\n";
        echo "🧑‍💻 Usuario admin: admin@tiendajoyeria.com / Contraseña: admin123\n";
    }
}
