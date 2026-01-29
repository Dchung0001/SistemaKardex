<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\ProductionOrder;
use App\Models\Stock;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $stockByWarehouse = Stock::with(['product', 'warehouse'])
            ->where('quantity', '>', 0)
            ->get()
            ->groupBy('warehouse.name');

        $inputConsumption = InventoryMovement::select(
                'products.name as product_name',
                DB::raw('SUM(inventory_movements.quantity) as total_consumed')
            )
            ->join('products', 'products.id', '=', 'inventory_movements.product_id')
            ->where('movement_type', 'exit')
            ->where('movement_reason', 'production')
            ->groupBy('products.id', 'products.name')
            ->get();

        $productionHistory = ProductionOrder::with(['product', 'user'])
            ->where('status', 'completed')
            ->latest('completed_at')
            ->take(10)
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'stockByWarehouse' => $stockByWarehouse,
                'inputConsumption' => $inputConsumption,
                'productionHistory' => $productionHistory
            ]);
        }

        return view('reports.index', compact('stockByWarehouse', 'inputConsumption', 'productionHistory'));
    }
    /**
     * Stock por almacén
     */
    public function stockByWarehouse()
    {
        $stock = Stock::with(['product', 'warehouse'])
            ->where('quantity', '>', 0)
            ->get()
            ->groupBy('warehouse.name');

        return response()->json($stock);
    }

    /**
     * Consumo de insumos por producto
     */
    public function inputConsumption()
    {
        $consumption = InventoryMovement::select(
            'products.name as product_name',
            DB::raw('SUM(inventory_movements.quantity) as total_consumed')
        )
        ->join('products', 'products.id', '=', 'inventory_movements.product_id')
        ->where('movement_type', 'exit')
        ->where('movement_reason', 'production')
        ->groupBy('products.id', 'products.name')
        ->get();

        return response()->json($consumption);
    }

    /**
     * Historial de producción
     */
    public function productionHistory()
    {
        $history = ProductionOrder::with(['product', 'formula', 'user'])
            ->where('status', 'completed')
            ->latest('completed_at')
            ->get();

        return response()->json($history);
    }

    /**
     * Alertas de stock bajo
     */
    public function lowStockAlerts()
    {
        $lowStock = Stock::with(['product', 'warehouse'])
            ->join('products', 'products.id', '=', 'stock.product_id')
            ->whereColumn('stock.quantity', '<', 'products.minimum_stock')
            ->get();

        return response()->json($lowStock);
    }

    /**
     * Reporte de Kardex Valorizado
     */
    public function valuedKardex(Request $request)
    {
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::all();
        
        $productId = $request->get('product_id');
        $warehouseId = $request->get('warehouse_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $movements = collect();
        $product = null;

        if ($productId) {
            $product = Product::findOrFail($productId);
            $query = InventoryMovement::with(['warehouse', 'user'])
                ->where('product_id', $productId)
                ->orderBy('movement_date', 'asc')
                ->orderBy('created_at', 'asc');

            if ($warehouseId) {
                $query->where('warehouse_id', $warehouseId);
            }

            if ($startDate) {
                $query->where('movement_date', '>=', $startDate);
            }

            if ($endDate) {
                $query->where('movement_date', '<=', $endDate . ' 23:59:59');
            }

            $movements = $query->get();
        }

        return view('reports.valued-kardex', compact('products', 'warehouses', 'movements', 'product'));
    }

    /**
     * Exportar Kardex Valorizado a PDF
     */
    public function exportValuedKardexPdf(Request $request)
    {
        $productId = $request->get('product_id');
        $warehouseId = $request->get('warehouse_id');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if (!$productId) {
            return redirect()->back()->with('error', 'Debe seleccionar un producto');
        }

        $product = Product::findOrFail($productId);
        $query = InventoryMovement::with(['warehouse', 'user'])
            ->where('product_id', $productId)
            ->orderBy('movement_date', 'asc')
            ->orderBy('created_at', 'asc');

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        if ($startDate) {
            $query->where('movement_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('movement_date', '<=', $endDate . ' 23:59:59');
        }

        $movements = $query->get();
        $warehouse = $warehouseId ? Warehouse::find($warehouseId) : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.valued-kardex-pdf', [
            'product' => $product,
            'movements' => $movements,
            'warehouse' => $warehouse,
            'startDate' => $startDate,
            'endDate' => $endDate
        ])->setPaper('a4', 'landscape');

        return $pdf->download("Kardex_Valorizado_{$product->code}_" . date('Ymd_His') . ".pdf");
    }
}
