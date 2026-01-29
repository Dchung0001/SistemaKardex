@extends('layouts.app')

@section('title', 'Detalle de Fórmula: ' . $formula->name)

@section('content')
<div class="mb-6">
    <a href="/formulas" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Volver a la lista
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <div>
                    <span class="text-xs font-mono text-blue-600 font-bold bg-blue-50 px-2 py-1 rounded mb-1 inline-block">{{ $formula->code }}</span>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $formula->name }}</h3>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $formula->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $formula->is_active ? 'Fórmula Activa' : 'Fórmula Inactiva' }}
                </span>
            </div>
            
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-100">
                        <p class="text-[10px] uppercase font-bold text-blue-400 tracking-widest mb-1">Producto a Producir</p>
                        <p class="text-lg font-bold text-slate-800">{{ $formula->product->name }}</p>
                        <p class="text-xs text-slate-500 font-mono">{{ $formula->product->code }}</p>
                    </div>
                    <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                        <p class="text-[10px] uppercase font-bold text-purple-400 tracking-widest mb-1">Rendimiento Estándar</p>
                        <p class="text-lg font-bold text-slate-800">{{ number_format($formula->yield_quantity, 2) }} {{ $formula->product->unit_of_measure }}</p>
                        <p class="text-xs text-slate-500">Cantidad base por ejecución</p>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-list-ul text-blue-500"></i>
                        Insumos y Materiales Requeridos
                    </h4>
                    <div class="bg-slate-50 rounded-2xl border border-slate-100 overflow-hidden">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-100 text-slate-500 text-[10px] uppercase tracking-wider font-bold">
                                <tr>
                                    <th class="px-6 py-3">Insumo</th>
                                    <th class="px-6 py-3">Almacén Origen</th>
                                    <th class="px-6 py-3 text-right">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($formula->details as $detail)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">{{ $detail->product->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $detail->product->code }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 text-xs">
                                        <i class="fas fa-warehouse mr-1 text-slate-300"></i>
                                        {{ $detail->warehouse->name }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-blue-600">
                                        {{ number_format($detail->quantity_required, 2) }} {{ $detail->product->unit_of_measure }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar / Notes -->
    <div class="space-y-8">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                <h4 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    Información Adicional
                </h4>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Descripción</label>
                    <p class="text-sm text-slate-600 italic">
                        {{ $formula->description ?: 'Sin descripción adicional.' }}
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-50">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Creado en</label>
                    <p class="text-sm text-slate-600">{{ $formula->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="pt-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Última actualización</label>
                    <p class="text-sm text-slate-600">{{ $formula->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-lg shadow-blue-200">
            <h4 class="font-bold mb-2">Acciones Rápidas</h4>
            <p class="text-xs text-blue-100 mb-4">Puedes modificar esta receta o realizar una nueva orden de producción basada en ella.</p>
            <div class="grid grid-cols-1 gap-2">
                <a href="/production" class="bg-white text-blue-600 hover:bg-blue-50 py-2 rounded-lg font-bold text-xs text-center transition-all">
                    <i class="fas fa-industry mr-1"></i> Crear Orden
                </a>
                <button onclick="editFormula({{ $formula->id }})" class="bg-blue-500 text-white hover:bg-blue-400 py-2 rounded-lg font-bold text-xs text-center transition-all">
                    <i class="fas fa-edit mr-1"></i> Editar Fórmula
                </button>
            </div>
        </div>
    </div>
</div>
@include('formulas.partials.modal')

@push('scripts')
    @include('formulas.partials.scripts')
@endpush
@endsection
