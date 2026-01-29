<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class InventoryMovementController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $query = InventoryMovement::with('product', 'warehouse', 'user');

        if ($request->has('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->has('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('movement_date', [$request->start_date, $request->end_date]);
        }

        $movements = $query->latest('movement_date')->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($movements);
        }

        $products = \App\Models\Product::where('is_active', true)->get();
        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();

        return view('inventory.index', compact('movements', 'products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'movement_type' => 'required|in:entry,exit',
            'movement_reason' => 'required|in:purchase,adjustment,transfer,return,sale,waste',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        if ($validated['movement_type'] === 'exit') {
            if (!$this->inventoryService->hasEnoughStock($validated['warehouse_id'], $validated['product_id'], $validated['quantity'])) {
                return response()->json(['message' => 'Stock insuficiente para realizar el ajuste de salida'], 422);
            }
        }

        $movement = $this->inventoryService->registerMovement([
            'warehouse_id' => $validated['warehouse_id'],
            'product_id' => $validated['product_id'],
            'movement_type' => $validated['movement_type'],
            'movement_reason' => $validated['movement_reason'],
            'quantity' => $validated['quantity'],
            'user_id' => auth()->id() ?? 1,
            'movement_date' => now(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json($movement, 201);
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'source_warehouse_id' => 'required|exists:warehouses,id',
            'target_warehouse_id' => 'required|exists:warehouses,id|different:source_warehouse_id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        if (!$this->inventoryService->hasEnoughStock($validated['source_warehouse_id'], $validated['product_id'], $validated['quantity'])) {
            return response()->json(['message' => 'Stock insuficiente en el almacén de origen para realizar la transferencia'], 422);
        }

        $result = $this->inventoryService->registerTransfer([
            'source_warehouse_id' => $validated['source_warehouse_id'],
            'target_warehouse_id' => $validated['target_warehouse_id'],
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'user_id' => auth()->id() ?? 1,
            'notes' => $validated['notes'],
        ]);

        return response()->json($result, 201);
    }
}
