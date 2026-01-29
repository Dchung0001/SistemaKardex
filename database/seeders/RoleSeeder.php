<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrador',
                'description' => 'Acceso total al sistema',
                'permissions' => ['*'],
            ],
            [
                'name' => 'Supervisor',
                'description' => 'Gestión de producción y reportes',
                'permissions' => [
                    'products.*',
                    'warehouses.view',
                    'formulas.*',
                    'production.*',
                    'reports.*',
                ],
            ],
            [
                'name' => 'Operador de Almacén',
                'description' => 'Movimientos de inventario y consultas de stock',
                'permissions' => [
                    'products.view',
                    'warehouses.view',
                    'inventory.movements',
                    'stock.view',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
