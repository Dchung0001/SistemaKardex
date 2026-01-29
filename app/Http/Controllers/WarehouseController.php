<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        
        if ($request->wantsJson()) {
            return response()->json($warehouses);
        }

        return view('warehouses.index', compact('warehouses'));
    }

    public function inventory(Warehouse $warehouse)
    {
        $inventory = $warehouse->stock()->with('product')->where('quantity', '>', 0)->paginate(20);
        return view('warehouses.inventory', compact('warehouse', 'inventory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:warehouses,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $warehouse = Warehouse::create($validated);
        return response()->json($warehouse, 201);
    }

    public function show(Warehouse $warehouse)
    {
        return response()->json($warehouse->load('stock.product'));
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $warehouse->update($validated);
        return response()->json($warehouse);
    }

    public function destroy(Warehouse $warehouse)
    {
        // Verificar si tiene stock
        if ($warehouse->stock()->where('quantity', '>', 0)->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un almacén que tiene stock activo.'
            ], 422);
        }

        $warehouse->delete();
        return response()->json(null, 204);
    }
}
