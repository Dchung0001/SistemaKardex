@extends('layouts.app')

@section('title', 'Inventario: ' . $warehouse->name)

@section('content')
<div class="mb-6">
    <a href="/warehouses" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Volver a Almacenes
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h3 class="text-xl font-bold text-slate-800">Stock Actual en {{ $warehouse->name }}</h3>
            <p class="text-xs text-slate-500">Consulta los niveles detallados de cada producto en este almacén</p>
        </div>
        <div class="flex items-center gap-2 text-xs font-mono bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg border border-blue-100">
            <i class="fas fa-barcode"></i>
            {{ $warehouse->code }}
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-400 text-[10px] uppercase font-bold tracking-widest">
                <tr>
                    <th class="px-6 py-4">Producto</th>
                    <th class="px-6 py-4">Tipo</th>
                    <th class="px-6 py-4">U. Medida</th>
                    <th class="px-6 py-4 text-right">Cant. Disponible</th>
                    <th class="px-6 py-4 text-right">Cant. Mínima</th>
                    <th class="px-6 py-4 text-center">Estado Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($inventory as $item)
                <tr class="hover:bg-blue-50/20 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $item->product->name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ $item->product->code }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $item->product->productType->code == 'INPUT' ? 'bg-orange-100 text-orange-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $item->product->productType->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500 uppercase font-medium">{{ $item->product->unit_of_measure }}</td>
                    <td class="px-6 py-4 text-right font-bold text-slate-900">{{ number_format($item->quantity, 2) }}</td>
                    <td class="px-6 py-4 text-right text-slate-400">{{ number_format($item->product->minimum_stock, 2) }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($item->quantity <= $item->product->minimum_stock)
                            <span class="px-2 py-1 rounded-lg bg-red-100 text-red-700 text-[10px] font-bold shadow-sm">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Stock Bajo
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-lg bg-green-100 text-green-700 text-[10px] font-bold shadow-sm">
                                <i class="fas fa-check-circle mr-1"></i> Normal
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                                <i class="fas fa-box-open text-3xl"></i>
                            </div>
                            <p class="text-slate-500 font-medium">No hay productos con stock disponible en este almacén.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($inventory->hasPages())
    <div class="p-6 border-t border-slate-100 bg-slate-50/50">
        {{ $inventory->links() }}
    </div>
    @endif
</div>
@endsection
