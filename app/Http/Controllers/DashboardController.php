<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\ProductionOrder;
use App\Models\Stock;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalWarehouses = Warehouse::count();
        $productionThisMonth = ProductionOrder::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Alerta de stock bajo: cantidad en stock <= stock mínimo del producto
        $lowStockProducts = Stock::with(['product', 'warehouse'])
            ->whereHas('product', function($query) {
                $query->whereColumn('stock.quantity', '<=', 'products.minimum_stock');
            })
            ->get();
            
        $lowStockCount = $lowStockProducts->pluck('product_id')->unique()->count();
        
        $recentOrders = ProductionOrder::with('product')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalProducts', 
            'totalWarehouses', 
            'productionThisMonth', 
            'lowStockCount',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
