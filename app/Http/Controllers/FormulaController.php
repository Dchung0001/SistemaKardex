<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\FormulaDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormulaController extends Controller
{
    public function index(Request $request)
    {
        $formulas = Formula::with('product', 'details.product')->latest()->get();
        
        if ($request->wantsJson()) {
            return response()->json($formulas);
        }

        $products = \App\Models\Product::where('is_active', true)->whereHas('productType', function($q) {
            $q->where('code', 'INPUT');
        })->get();
        $finishedProducts = \App\Models\Product::where('is_active', true)->whereHas('productType', function($q) {
            $q->where('code', 'FINISHED');
        })->get();
        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();

        return view('formulas.index', compact('formulas', 'products', 'finishedProducts', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'code' => 'required|unique:formulas,code',
            'name' => 'required|string|max:150',
            'yield_quantity' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.warehouse_id' => 'required|exists:warehouses,id',
            'details.*.quantity_required' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($validated) {
            $formula = Formula::create([
                'product_id' => $validated['product_id'],
                'code' => $validated['code'],
                'name' => $validated['name'],
                'yield_quantity' => $validated['yield_quantity'],
                'description' => $validated['description'] ?? null,
            ]);

            foreach ($validated['details'] as $detail) {
                $formula->details()->create($detail);
            }

            return response()->json($formula->load('details.product', 'details.warehouse'), 201);
        });
    }

    public function show(Formula $formula, Request $request)
    {
        $formula->load('product', 'details.product', 'details.warehouse');
        
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($formula);
        }

        $products = \App\Models\Product::where('is_active', true)
            ->whereHas('productType', function($q) {
                $q->where('code', 'INPUT');
            })->get();
        $finishedProducts = \App\Models\Product::where('is_active', true)
            ->whereHas('productType', function($q) {
                $q->where('code', 'FINISHED');
            })->get();
        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();

        return view('formulas.show', compact('formula', 'products', 'finishedProducts', 'warehouses'));
    }

    public function update(Request $request, Formula $formula)
    {
        $validated = $request->validate([
            'product_id' => 'sometimes|required|exists:products,id',
            'code' => 'sometimes|required|unique:formulas,code,' . $formula->id,
            'name' => 'sometimes|required|string|max:150',
            'yield_quantity' => 'sometimes|required|numeric|min:0.01',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'details' => 'sometimes|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.warehouse_id' => 'required|exists:warehouses,id',
            'details.*.quantity_required' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($validated, $formula) {
            $formula->update($validated);

            if (isset($validated['details'])) {
                $formula->details()->delete();
                foreach ($validated['details'] as $detail) {
                    $formula->details()->create($detail);
                }
            }

            return response()->json($formula->load('details.product', 'details.warehouse'));
        });
    }

    public function destroy(Formula $formula)
    {
        // Verificar si la fórmula ha sido usada en órdenes de producción
        if ($formula->productionOrders()->count() > 0) {
            return response()->json([
                'message' => 'No se puede eliminar una fórmula que ya ha sido utilizada en órdenes de producción.'
            ], 422);
        }

        return DB::transaction(function () use ($formula) {
            $formula->details()->delete();
            $formula->delete();
            return response()->json(null, 204);
        });
    }
}
