<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\FormulaController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');
    Route::match(['get', 'post'], '/logout', 'logout')->name('logout');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Home / Redirect
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::middleware('permission:products')->controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('products.index');
    });

    // Formulas
    Route::middleware('permission:formulas')->controller(FormulaController::class)->group(function () {
        Route::get('/formulas', 'index')->name('formulas.index');
        Route::get('/formulas/{formula}', 'show')->name('formulas.show');
    });

    // Production
    Route::middleware('permission:production')->controller(ProductionOrderController::class)->group(function () {
        Route::get('/production', 'index')->name('production.index');
        Route::get('/production/pending/list', 'pending')->name('production.pending.list');
        Route::get('/production/{production_order}', 'show')->name('production.show');
        Route::post('/production/{production_order}/process', 'process')->name('production.process');
        Route::post('/production/{production_order}/complete', 'complete')->name('production.complete');
    });

    // Inventory
    Route::middleware('permission:inventory')->controller(InventoryMovementController::class)->group(function () {
        Route::get('/inventory', 'index')->name('inventory.index');
        Route::post('/inventory/transfer', 'transfer')->name('inventory.transfer');
    });

    // Warehouses
    Route::middleware('permission:warehouses')->controller(WarehouseController::class)->group(function () {
        Route::get('/warehouses', 'index')->name('warehouses.index');
        Route::get('/warehouses/{warehouse}/inventory', 'inventory')->name('warehouses.inventory');
    });

    // Reports
    Route::middleware('permission:reports')->controller(ReportController::class)->group(function () {
        Route::get('/reports', 'index')->name('reports.index');
        Route::get('/reports/valued-kardex', 'valuedKardex')->name('reports.valued-kardex');
        Route::get('/reports/valued-kardex/pdf', 'exportValuedKardexPdf')->name('reports.valued-kardex.pdf');
    });

    // Administration (Users & Roles)
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index')->middleware('permission:users');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:roles');
    });
});
