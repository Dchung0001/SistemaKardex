<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Http\Request;

use App\Services\InventoryService;

class ProductController extends Controller
{
    protected $inventoryService;

    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(Request $request)
    {
        $products = Product::with(['productType', 'stock.warehouse'])->latest()->paginate(10);
        
        if ($request->wantsJson()) {
            return response()->json($products);
        }

        $productTypes = \App\Models\ProductType::all();
        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();
        
        return view('products.index', compact('products', 'productTypes', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type_id' => 'required|exists:product_types,id',
            'code' => 'required|unique:products,code',
            'name' => 'required|string|max:150',
            'unit_of_measure' => 'required|string|max:20',
            'minimum_stock' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'initial_stock' => 'nullable|numeric|min:0',
        ]);

        $product = Product::create($validated);

        if ($request->filled('warehouse_id') && $request->initial_stock > 0) {
            $this->inventoryService->registerMovement([
                'product_id' => $product->id,
                'warehouse_id' => $request->warehouse_id,
                'quantity' => $request->initial_stock,
                'movement_type' => 'entry',
                'movement_reason' => 'adjustment',
                'movement_date' => now(),
                'user_id' => auth()->id() ?? 1, // Fallback to 1 if not auth (for testing)
                'notes' => 'Inventario Inicial'
            ]);
        }

        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load('productType', 'stock.warehouse'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'unit_of_measure' => 'sometimes|required|string|max:20',
            'minimum_stock' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        // Solo el administrador puede cambiar el estado
        if ($request->has('is_active') && !auth()->user()->isAdmin()) {
            unset($validated['is_active']);
        }

        $product->update($validated);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        // 1. Verificar si tiene stock físico
        $totalStock = $product->stock()->sum('quantity');
        if ($totalStock > 0) {
            return response()->json([
                'message' => "No se puede eliminar el producto porque tiene un stock actual de $totalStock unidades. Realice un ajuste de salida primero."
            ], 422);
        }

        // 2. Verificar si tiene historial de movimientos (Foreign Key)
        if ($product->inventoryMovements()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: Este producto ya tiene historial de movimientos. Para no usarlo más, use la opción "Editar" y desactive el producto.'
            ], 422);
        }

        // 3. Verificar si está en alguna fórmula
        if ($product->formulaDetails()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar: Este producto es parte de una o más fórmulas de producción.'
            ], 422);
        }

        try {
            $product->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error técnico al intentar eliminar: ' . $e->getMessage()
            ], 500);
        }
    }
}
