<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\ProductionOrder;
use App\Services\ProductionService;
use Illuminate\Http\Request;
use Exception;

class ProductionOrderController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
    }

    public function index(Request $request)
    {
        $orders = ProductionOrder::with('product', 'formula', 'user')->latest()->paginate(10);
        
        if ($request->wantsJson()) {
            return response()->json($orders);
        }

        $formulas = \App\Models\Formula::where('is_active', true)->with('product')->get();
        $warehouses = \App\Models\Warehouse::where('is_active', true)->get();

        return view('production.index', compact('orders', 'formulas', 'warehouses'));
    }

    public function pending()
    {
        $orders = ProductionOrder::with('product', 'formula')
            ->whereIn('status', ['pending', 'in_progress'])
            ->latest()
            ->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formula_id' => 'required|exists:formulas,id',
            'quantity_to_produce' => 'required|numeric|min:0.01',
            'target_warehouse_id' => 'required|exists:warehouses,id',
            'production_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $formula = Formula::find($validated['formula_id']);
        
        // Validar stock antes de crear (opcional, pero recomendado)
        $validation = $formula->validateStock($validated['quantity_to_produce']);
        if (!$validation['valid']) {
            return response()->json([
                'message' => 'Stock insuficiente para iniciar la producción',
                'errors' => $validation['errors'],
                'details' => $validation['details']
            ], 422);
        }

        $order = ProductionOrder::create([
            'order_number' => ProductionOrder::generateOrderNumber(),
            'formula_id' => $formula->id,
            'product_id' => $formula->product_id,
            'quantity_to_produce' => $validated['quantity_to_produce'],
            'target_warehouse_id' => $validated['target_warehouse_id'],
            'status' => 'pending',
            'user_id' => auth()->id() ?? 1, // Fallback para pruebas si no hay auth
            'production_date' => $validated['production_date'],
            'notes' => $validated['notes'],
        ]);

        return response()->json($order, 201);
    }

    public function process(ProductionOrder $productionOrder, Request $request)
    {
        try {
            if ($productionOrder->status === 'pending') {
                $order = $this->productionService->startProduction($productionOrder);
                $message = 'Producción iniciada exitosamente. La orden está ahora "En Proceso".';
            } else {
                throw new Exception("La orden debe estar pendiente para ser iniciada.");
            }
            
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'order' => $order->load('product', 'formula')
                ]);
            }

            return redirect()->back()->with('success', $message);
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Error al iniciar la producción',
                    'error' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function complete(ProductionOrder $productionOrder, Request $request)
    {
        try {
            if ($productionOrder->status === 'in_progress') {
                $order = $this->productionService->completeProduction($productionOrder);
                $message = 'Producción completada exitosamente. Se han descontado los insumos y cargado el stock del producto terminado.';
            } else {
                throw new Exception("La orden debe estar en proceso para ser completada.");
            }
            
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'order' => $order->load('details.product', 'inventoryMovements')
                ]);
            }

            return redirect()->back()->with('success', $message);
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Error al completar la producción',
                    'error' => $e->getMessage()
                ], 400);
            }

            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function show(ProductionOrder $productionOrder, Request $request)
    {
        $productionOrder->load('product', 'formula', 'details.product', 'inventoryMovements.warehouse');

        if ($request->wantsJson()) {
            return response()->json($productionOrder);
        }

        return view('production.show', ['order' => $productionOrder]);
    }

    public function cancel(ProductionOrder $productionOrder)
    {
        if ($productionOrder->status !== 'pending') {
            return response()->json(['message' => 'Solo se pueden cancelar órdenes pendientes'], 400);
        }
        $productionOrder->cancel();
        return response()->json(['message' => 'Orden de producción cancelada']);
    }
}
