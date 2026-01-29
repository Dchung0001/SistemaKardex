<?php

use App\Http\Controllers\FormulaController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Rutas del Sistema de Almacén y Producción
    Route::middleware('permission:products')->apiResource('products', ProductController::class);
    Route::middleware('permission:warehouses')->apiResource('warehouses', WarehouseController::class);
    Route::middleware('permission:formulas')->apiResource('formulas', FormulaController::class);
    
    // Rutas Administrativas protegidas por el Middleware de Admin
    Route::middleware('admin')->group(function () {
        Route::apiResource('users', UserController::class)->middleware('permission:users');
        Route::apiResource('roles', RoleController::class)->middleware('permission:roles');
    });

    Route::middleware('permission:production')->group(function () {
        Route::apiResource('production-orders', ProductionOrderController::class)->except(['update', 'destroy']);
        Route::post('production-orders/{production_order}/process', [ProductionOrderController::class, 'process']);
        Route::post('production-orders/{production_order}/complete', [ProductionOrderController::class, 'complete']);
        Route::post('production-orders/{production_order}/cancel', [ProductionOrderController::class, 'cancel']);
    });

    Route::middleware('permission:inventory')->group(function () {
        Route::get('inventory-movements', [InventoryMovementController::class, 'index']);
        Route::post('inventory-movements', [InventoryMovementController::class, 'store']);
        Route::post('inventory-movements/transfer', [InventoryMovementController::class, 'transfer']);
    });

    // Reportes
    Route::middleware('permission:reports')->prefix('reports')->group(function () {
        Route::get('stock-by-warehouse', [ReportController::class, 'stockByWarehouse']);
        Route::get('input-consumption', [ReportController::class, 'inputConsumption']);
        Route::get('production-history', [ReportController::class, 'productionHistory']);
        Route::get('low-stock-alerts', [ReportController::class, 'lowStockAlerts']);
    });
});
