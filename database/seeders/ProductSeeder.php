<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $input_type = ProductType::where('code', 'INPUT')->first();
        $finished_type = ProductType::where('code', 'FINISHED')->first();
        $warehouse_insumos = Warehouse::where('code', 'ALM-INS')->first();
        $warehouse_fin = Warehouse::where('code', 'ALM-FIN')->first();

        // Insumos
        $insumos = [
            [
                'product_type_id' => $input_type->id,
                'code' => 'INS-B',
                'name' => 'Insumo B',
                'unit_of_measure' => 'unid',
                'minimum_stock' => 50,
                'price' => 10.50,
            ],
            [
                'product_type_id' => $input_type->id,
                'code' => 'INS-C',
                'name' => 'Insumo C',
                'unit_of_measure' => 'unid',
                'minimum_stock' => 30,
                'price' => 5.25,
            ],
        ];

        foreach ($insumos as $data) {
            $product = Product::create($data);
            
            // Stock Inicial
            Stock::create([
                'warehouse_id' => $warehouse_insumos->id,
                'product_id' => $product->id,
                'quantity' => 200, // Stock inicial generoso para pruebas
                'last_movement_date' => now(),
            ]);
        }

        // Producto Terminado
        $producto_x = Product::create([
            'product_type_id' => $finished_type->id,
            'code' => 'PROD-X',
            'name' => 'Producto X',
            'unit_of_measure' => 'unid',
            'minimum_stock' => 10,
            'price' => 150.00,
        ]);

        // Stock Inicial Producto X (Vacío)
        Stock::create([
            'warehouse_id' => $warehouse_fin->id,
            'product_id' => $producto_x->id,
            'quantity' => 0,
            'last_movement_date' => now(),
        ]);
    }
}
