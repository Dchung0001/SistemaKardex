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

        $product->update($validated);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if ($product->stock()->where('quantity', '>', 0)->exists()) {
            return response()->json(['message' => 'No se puede eliminar un producto con stock activo'], 400);
        }
        $product->delete();
        return response()->json(null, 204);
    }
}
