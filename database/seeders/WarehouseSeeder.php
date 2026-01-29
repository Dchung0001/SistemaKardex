<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouses = [
            [
                'code' => 'ALM-INS',
                'name' => 'Almacén de Insumos',
                'description' => 'Almacén principal para materias primas e insumos',
                'location' => 'Zona A - Planta Baja',
            ],
            [
                'code' => 'ALM-PROD',
                'name' => 'Almacén de Producción',
                'description' => 'Área de productos en proceso',
                'location' => 'Zona B - Planta Alta',
            ],
            [
                'code' => 'ALM-FIN',
                'name' => 'Almacén de Productos Terminados',
                'description' => 'Depósito final de productos listos para la venta',
                'location' => 'Zona C - Expedición',
            ],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create($warehouse);
        }
    }
}
