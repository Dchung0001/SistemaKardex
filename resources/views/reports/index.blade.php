@extends('layouts.app')

@section('title', 'Análisis y Reportes')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Kardex Valorizado Card -->
    <a href="{{ route('reports.valued-kardex') }}" class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md hover:border-blue-200 transition-all group">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                <i class="fas fa-file-invoice-dollar text-xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-slate-800">Kardex Valorizado</h4>
                <p class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Nuevo Reporte</p>
            </div>
        </div>
        <p class="text-xs text-slate-600 mb-4">Consulta el historial detallado de movimientos por producto con saldos valorizados.</p>
        <div class="flex items-center text-blue-600 text-[10px] font-bold uppercase tracking-widest">
            <span>Generar Reporte</span>
            <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
        </div>
    </a>
    <!-- Stock Highlights -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fas fa-boxes text-blue-500"></i>
            Stock por Almacén
        </h3>
        <div class="space-y-4">
            @foreach($stockByWarehouse as $warehouseName => $items)
            <div class="border border-slate-50 rounded-xl p-4">
                <h4 class="text-sm font-bold text-slate-700 mb-2">{{ $warehouseName }}</h4>
                <div class="space-y-2">
                    @foreach($items->take(3) as $stock)
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-slate-500">{{ $stock->product?->name ?? 'N/A' }}</span>
                        <span class="font-bold text-slate-800">{{ number_format($stock->quantity, 0) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Production Efficiency -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-bar text-green-500"></i>
            Consumo de Insumos
        </h3>
        <div class="space-y-4">
            @foreach($inputConsumption as $consumption)
            <div>
                <div class="flex justify-between text-xs mb-1">
                    <span class="font-medium text-slate-600">{{ $consumption->product_name }}</span>
                    <span class="font-bold text-slate-800">{{ number_format($consumption->total_consumed, 0) }} unid</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5">
                    <div class="bg-blue-500 h-1.5 rounded-full" style="width: {{ min(100, $consumption->total_consumed / 2) }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
        <h3 class="font-bold text-slate-800 flex items-center gap-2">
            <i class="fas fa-history text-orange-500"></i>
            Historial de Producción Reciente
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase">
                <tr>
                    <th class="px-6 py-4">F. Completado</th>
                    <th class="px-6 py-4">Orden</th>
                    <th class="px-6 py-4">Producto</th>
                    <th class="px-6 py-4 text-right">Cant. Producida</th>
                    <th class="px-6 py-4">Responsable</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($productionHistory as $order)
                <tr>
                    <td class="px-6 py-4 text-slate-500">{{ $order->completed_at ? $order->completed_at->format('d/m/Y H:i') : '-' }}</td>
                    <td class="px-6 py-4 font-mono font-bold text-blue-600">{{ $order->order_number }}</td>
                    <td class="px-6 py-4 font-medium text-slate-700">{{ $order->product->name }}</td>
                    <td class="px-6 py-4 text-right font-bold">{{ number_format($order->quantity_to_produce, 0) }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $order->user?->name ?? 'Sistema' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
