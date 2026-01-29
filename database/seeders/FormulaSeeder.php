<?php

namespace Database\Seeders;

use App\Models\Formula;
use App\Models\FormulaDetail;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class FormulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $producto_x = Product::where('code', 'PROD-X')->first();
        $insumo_b = Product::where('code', 'INS-B')->first();
        $insumo_c = Product::where('code', 'INS-C')->first();
        $warehouse_insumos = Warehouse::where('code', 'ALM-INS')->first();

        $formula = Formula::create([
            'product_id' => $producto_x->id,
            'code' => 'FORM-X-01',
            'name' => 'Fórmula Estándar Producto X',
            'yield_quantity' => 1,
            'description' => 'Fórmula base para la producción estándar del Producto X',
        ]);

        // 5 unidades de Insumo B
        FormulaDetail::create([
            'formula_id' => $formula->id,
            'product_id' => $insumo_b->id,
            'warehouse_id' => $warehouse_insumos->id,
            'quantity_required' => 5,
        ]);

        // 2 unidades de Insumo C
        FormulaDetail::create([
            'formula_id' => $formula->id,
            'product_id' => $insumo_c->id,
            'warehouse_id' => $warehouse_insumos->id,
            'quantity_required' => 2,
        ]);
    }
}
