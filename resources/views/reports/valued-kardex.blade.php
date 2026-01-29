@extends('layouts.app')

@section('title', 'Kardex Valorizado')

@section('content')
<div class="space-y-6">
    <!-- Filtros -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('reports.valued-kardex') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Producto</label>
                <select name="product_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" required>
                    <option value="">-- Seleccionar Producto --</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                            [{{ $p->code }}] {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén (Opcional)</label>
                <select name="warehouse_id" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    <option value="">Todos los almacenes</option>
                    @foreach($warehouses as $w)
                        <option value="{{ $w->id }}" {{ request('warehouse_id') == $w->id ? 'selected' : '' }}>
                            {{ $w->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i>
                    Consultar
                </button>
                @if(request('product_id'))
                <a href="{{ route('reports.valued-kardex.pdf', request()->all()) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center justify-center gap-2">
                    <i class="fas fa-file-pdf"></i>
                    PDF
                </a>
                @endif
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Fecha Inicio</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Fecha Fin</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
            </div>
        </form>
    </div>

    @if($product)
    <!-- Resultados -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-4 md:p-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div class="min-w-0">
                    <h3 class="font-bold text-slate-800 text-lg truncate">Kardex: {{ $product->name }}</h3>
                    <p class="text-xs text-slate-500 truncate">Código: {{ $product->code }} | P.U.: S/ {{ number_format($product->price, 2) }}</p>
                </div>
                <div class="bg-blue-600 text-white px-4 py-2 rounded-xl shadow-lg shadow-blue-200 flex flex-row md:flex-col items-center md:items-center justify-between md:justify-center gap-2">
                    <span class="text-[10px] uppercase font-bold opacity-80">Stock Actual</span>
                    <span class="text-lg md:text-xl font-black">{{ number_format($product->total_stock, 2) }} {{ $product->unit_of_measure }}</span>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-slate-200">
            <table class="w-full text-left min-w-[1000px]">
                <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold border-b" rowspan="2">Fecha</th>
                        <th class="px-6 py-4 font-semibold border-b" rowspan="2">Motivo / Ref</th>
                        <th class="px-6 py-4 font-semibold text-center border-b border-r" colspan="3">Entradas</th>
                        <th class="px-6 py-4 font-semibold text-center border-b border-r" colspan="3">Salidas</th>
                        <th class="px-6 py-4 font-semibold text-center border-b" colspan="3">Saldos</th>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 font-semibold text-center bg-green-50/30">Cant.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-green-50/30">P.U.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-green-50/30 border-r">Total</th>
                        <th class="px-4 py-2 font-semibold text-center bg-red-50/30">Cant.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-red-50/30">P.U.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-red-50/30 border-r">Total</th>
                        <th class="px-4 py-2 font-semibold text-center bg-blue-50/30">Cant.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-blue-50/30">P.U.</th>
                        <th class="px-4 py-2 font-semibold text-center bg-blue-50/30">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php 
                        $running_qty = 0; 
                        $product_price = $product->price;
                    @endphp
                    @forelse($movements as $m)
                        @php
                            $is_entry = $m->movement_type === 'entry';
                            $qty = (float)$m->quantity;
                            if ($is_entry) {
                                $running_qty += $qty;
                            } else {
                                $running_qty -= $qty;
                            }
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-slate-500">
                                {{ $m->movement_date->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                <span class="font-bold">{{ strtoupper($m->movement_reason) }}</span>
                                <p class="text-[10px] text-slate-400">Ref: {{ $m->reference_type ? class_basename($m->reference_type) . ' #' . $m->reference_id : 'N/A' }}</p>
                            </td>
                            <!-- ENTRADAS -->
                            <td class="px-4 py-4 text-center text-green-600 font-bold bg-green-50/10">
                                {{ $is_entry ? number_format($qty, 2) : '-' }}
                            </td>
                            <td class="px-4 py-4 text-center text-slate-400 bg-green-50/10">
                                {{ $is_entry ? number_format($product_price, 2) : '-' }}
                            </td>
                            <td class="px-4 py-4 text-center text-green-700 font-black bg-green-50/10 border-r">
                                {{ $is_entry ? 'S/ ' . number_format($qty * $product_price, 2) : '-' }}
                            </td>
                            <!-- SALIDAS -->
                            <td class="px-4 py-4 text-center text-red-600 font-bold bg-red-50/10">
                                {{ !$is_entry ? number_format($qty, 2) : '-' }}
                            </td>
                            <td class="px-4 py-4 text-center text-slate-400 bg-red-50/10">
                                {{ !$is_entry ? number_format($product_price, 2) : '-' }}
                            </td>
                            <td class="px-4 py-4 text-center text-red-700 font-black bg-red-50/10 border-r">
                                {{ !$is_entry ? 'S/ ' . number_format($qty * $product_price, 2) : '-' }}
                            </td>
                            <!-- SALDOS -->
                            <td class="px-4 py-4 text-center text-blue-600 font-bold bg-blue-50/10">
                                {{ number_format($running_qty, 2) }}
                            </td>
                            <td class="px-4 py-4 text-center text-slate-400 bg-blue-50/10">
                                {{ number_format($product_price, 2) }}
                            </td>
                            <td class="px-4 py-4 text-center text-blue-700 font-black bg-blue-50/10">
                                S/ {{ number_format($running_qty * $product_price, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-6 py-12 text-center text-slate-400">
                                <i class="fas fa-info-circle text-4xl mb-4 block opacity-20"></i>
                                No se encontraron movimientos para los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-12 text-center">
        <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-chart-bar text-3xl"></i>
        </div>
        <h4 class="text-xl font-bold text-slate-800 mb-2">Consulta de Kardex Valorizado</h4>
        <p class="text-slate-500 max-w-md mx-auto">Selecciona un producto y los filtros deseados para visualizar el reporte detallado de movimientos y valorización.</p>
    </div>
    @endif
</div>
@endsection
