@extends('layouts.app')

@section('title', 'Detalle de Orden: ' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="/production" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Volver a la lista
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $order->order_number }}</h3>
                    <p class="text-xs text-slate-500 font-medium">Orden de Fabricación</p>
                </div>
                @php
                    $statusClasses = [
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        'in_progress' => 'bg-blue-100 text-blue-700',
                        'completed' => 'bg-green-100 text-green-700',
                        'cancelled' => 'bg-red-100 text-red-700',
                    ];
                    $statusLabels = [
                        'pending' => 'Pendiente',
                        'in_progress' => 'En Proceso',
                        'completed' => 'Completada',
                        'cancelled' => 'Cancelada',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClasses[$order->status] }}">
                    {{ $statusLabels[$order->status] }}
                </span>
            </div>
            
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div class="p-4 rounded-xl border border-slate-100">
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mb-1">Producto Terminado</p>
                        <p class="text-lg font-bold text-slate-800">{{ $order->product->name }}</p>
                        <p class="text-xs text-slate-500 font-mono">{{ $order->product->code }}</p>
                    </div>
                    <div class="p-4 rounded-xl border border-slate-100">
                        <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mb-1">Cantidad Planeada</p>
                        <p class="text-lg font-bold text-slate-800">{{ number_format($order->quantity_to_produce, 2) }} {{ $order->product->unit_of_measure }}</p>
                        <p class="text-xs text-slate-500 font-mono">Fórmula: {{ $order->formula->name }}</p>
                    </div>
                </div>

                @if($order->inventoryMovements->count() > 0)
                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-exchange-alt text-blue-500"></i>
                        Movimientos de Inventario Relacionados
                    </h4>
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-100 text-slate-500 text-[10px] uppercase tracking-wider font-bold">
                                <tr>
                                    <th class="px-6 py-3">Fecha</th>
                                    <th class="px-6 py-3">Producto</th>
                                    <th class="px-6 py-3">Almacén</th>
                                    <th class="px-6 py-3">Tipo</th>
                                    <th class="px-6 py-3 text-right">Cant.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($order->inventoryMovements as $movement)
                                <tr>
                                    <td class="px-6 py-4 text-slate-500 text-xs">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">{{ $movement->product->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 text-xs">{{ $movement->warehouse->name }}</td>
                                    <td class="px-6 py-4">
                                        <span class="font-bold {{ $movement->movement_type == 'entry' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $movement->movement_type == 'entry' ? 'Entrada' : 'Salida' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-slate-800">
                                        {{ number_format($movement->quantity, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="bg-slate-50 rounded-2xl p-8 text-center text-slate-400 border border-dashed border-slate-200">
                    <i class="fas fa-info-circle text-2xl mb-2"></i>
                    <p class="text-sm">Aún no se han registrado movimientos para esta orden.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar / Info -->
    <div class="space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h4 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    Información de Seguimiento
                </h4>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Fecha Programada</label>
                    <p class="text-sm text-slate-600 font-bold">{{ $order->production_date->format('d/m/Y') }}</p>
                </div>
                @if($order->completed_at)
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Fecha de Término</label>
                    <p class="text-sm text-green-600 font-bold">{{ $order->completed_at->format('d/m/Y H:i') }}</p>
                </div>
                @endif
                <div class="pt-4 border-t border-slate-50">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Registrado por</label>
                    <p class="text-sm text-slate-600 font-medium">System Admin</p>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Notas</label>
                    <p class="text-sm text-slate-600 italic">
                        {{ $order->notes ?: 'Sin notas adicionales.' }}
                    </p>
                </div>
            </div>
        </div>

        @if($order->status == 'pending' || $order->status == 'in_progress')
        <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-lg shadow-blue-200">
            <h4 class="font-bold mb-2">Acciones de Orden</h4>
            <div class="grid grid-cols-1 gap-2 mt-4">
                @if($order->status == 'pending')
                <form action="{{ route('production.process', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-white text-blue-600 hover:bg-blue-50 py-2 rounded-lg font-bold text-xs transition-all">
                        Iniciar Producción
                    </button>
                </form>
                <button onclick="cancelOrder({{ $order->id }})" class="w-full bg-red-400/20 text-white border border-white/20 hover:bg-red-400/40 py-2 rounded-lg font-bold text-xs transition-all">
                    Cancelar Orden
                </button>
                @endif

                @if($order->status == 'in_progress')
                <form action="{{ route('production.complete', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-500 text-white hover:bg-green-400 py-2 rounded-lg font-bold text-xs transition-all">
                        Finalizar Producción
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
