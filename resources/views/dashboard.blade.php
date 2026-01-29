@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stats Cards -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
            <i class="fas fa-box text-2xl"></i>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Total Productos</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ $totalProducts }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
            <i class="fas fa-warehouse text-2xl"></i>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Almacenes</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ $totalWarehouses }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600">
            <i class="fas fa-industry text-2xl"></i>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Producción Mes</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ $productionThisMonth }}</h3>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-red-600">
            <i class="fas fa-exclamation-triangle text-2xl"></i>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Stock Bajo</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ $lowStockCount }}</h3>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Production Orders -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-bold text-slate-800">Órdenes de Producción Recientes</h3>
                <a href="/production" class="text-blue-600 text-sm font-semibold hover:underline">Ver todas</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Nº Orden</th>
                            <th class="px-6 py-4 font-semibold">Producto</th>
                            <th class="px-6 py-4 font-semibold text-right">Cant.</th>
                            <th class="px-6 py-4 font-semibold">Estado</th>
                            <th class="px-6 py-4 font-semibold">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($recentOrders as $order)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-700">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $order->product->name }}</td>
                            <td class="px-6 py-4 text-right text-slate-600 font-bold">{{ number_format($order->quantity, 2) }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                        'processing' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'completed' => 'bg-green-100 text-green-700 border-green-200',
                                        'cancelled' => 'bg-slate-100 text-slate-500 border-slate-200'
                                    ];
                                    $statusNames = [
                                        'pending' => 'Pendiente',
                                        'processing' => 'En proceso',
                                        'completed' => 'Completada',
                                        'cancelled' => 'Cancelada'
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 border {{ $statusClasses[$order->status] ?? 'bg-slate-100' }} rounded-full text-[10px] font-bold uppercase tracking-wider">
                                    {{ $statusNames[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Inventory Alerts -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 h-full">
            <div class="p-6 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Alertas de Stock Bajo</h3>
            </div>
            <div class="p-4 space-y-3 max-h-[500px] overflow-y-auto">
                @forelse($lowStockProducts->take(10) as $stock)
                <div class="p-3 bg-red-50/50 border border-red-100 rounded-xl flex gap-3 items-start">
                    <div class="text-red-500 mt-0.5"><i class="fas fa-exclamation-circle text-lg"></i></div>
                    <div class="flex-1">
                        <div class="flex justify-between items-start mb-0.5">
                            <p class="text-sm font-bold text-red-800 leading-tight">{{ $stock->product?->name ?? 'Producto desconocido' }}</p>
                            <span class="text-[10px] font-bold text-red-600 bg-red-100 px-1.5 py-0.5 rounded uppercase">{{ $stock->warehouse?->name ?? 'N/A' }}</span>
                        </div>
                        <p class="text-[11px] text-red-600">Stock actual: <span class="font-bold">{{ number_format($stock->quantity, 2) }}</span> (Mín: {{ number_format($stock->product->minimum_stock, 2) }})</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400">
                    <i class="fas fa-check-circle text-2xl mb-2 text-green-400"></i>
                    <p class="text-xs">No hay alertas de stock bajo</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
