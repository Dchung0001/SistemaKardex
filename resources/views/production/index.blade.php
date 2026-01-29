@extends('layouts.app')

@section('title', 'Órdenes de Producción')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Órdenes de Fabricación</h3>
            <p class="text-xs text-slate-500">Administra el ciclo de vida de tu producción</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
            <i class="fas fa-industry"></i>
            Nueva Orden
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Nº Orden</th>
                    <th class="px-6 py-4 font-semibold">Producto Terminado</th>
                    <th class="px-6 py-4 font-semibold">Fórmula</th>
                    <th class="px-6 py-4 font-semibold text-center">Cantidad</th>
                    <th class="px-6 py-4 font-semibold">Estado</th>
                    <th class="px-6 py-4 font-semibold">Fecha</th>
                    <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($orders as $order)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 font-mono font-medium text-blue-600">{{ $order->order_number }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $order->product?->name ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $order->formula?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-center font-bold text-slate-700">{{ number_format($order->quantity_to_produce, 2) }}</td>
                    <td class="px-6 py-4">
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
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $statusClasses[$order->status] }}">
                            {{ $statusLabels[$order->status] }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-500">{{ $order->production_date->format('d/m/Y') }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            @if($order->status == 'pending')
                            <form action="{{ route('production.process', $order->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="w-24 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-bold text-xs transition-all shadow-sm">
                                    Iniciar
                                </button>
                            </form>
                            <button onclick="cancelOrder({{ $order->id }})" class="w-24 bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-bold text-xs transition-all shadow-sm">
                                Cancelar
                            </button>
                            @endif

                            @if($order->status == 'in_progress')
                            <form action="{{ route('production.complete', $order->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="w-24 bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg font-bold text-xs transition-all shadow-sm">
                                    Finalizar
                                </button>
                            </form>
                            @endif
                            <a href="/production/{{ $order->id }}" class="p-2 text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-eye"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                        <i class="fas fa-info-circle mb-2 text-2xl"></i>
                        <p>No hay órdenes de producción registradas.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Orden de Producción -->
<div id="modal-production" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-lg mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">Nueva Orden de Fabricación</h3>
                <button onclick="toggleModal('modal-production')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="production-form" class="mt-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Seleccionar Fórmula</label>
                    <select id="po-formula" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        <option value="">Seleccione una fórmula...</option>
                        @foreach($formulas as $formula)
                        <option value="{{ $formula->id }}" data-product="{{ $formula->product_id }}" data-yield="{{ $formula->yield_quantity }}">
                            {{ $formula->name }} (Produce: {{ $formula->yield_quantity }} {{ $formula->product->unit_of_measure }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén de Destino (Producto Terminado)</label>
                    <select id="po-warehouse" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        <option value="">Seleccione un almacén...</option>
                        @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Cantidad a Producir</label>
                    <input type="number" step="0.01" id="po-quantity" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Fecha de Producción</label>
                    <input type="date" id="po-date" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Notas (Opcional)</label>
                    <textarea id="po-notes" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-production')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200">Crear Orden</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const productionForm = document.getElementById('production-form');
    const btnNewOrder = document.querySelector('button[class*="bg-blue-600"]');

    btnNewOrder.addEventListener('click', () => {
        productionForm.reset();
        document.getElementById('po-date').value = new Date().toISOString().split('T')[0];
        toggleModal('modal-production');
    });

    productionForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formulaSelect = document.getElementById('po-formula');
        const selectedOption = formulaSelect.options[formulaSelect.selectedIndex];
        
        const data = {
            formula_id: formulaSelect.value,
            product_id: selectedOption.getAttribute('data-product'),
            quantity_to_produce: document.getElementById('po-quantity').value,
            target_warehouse_id: document.getElementById('po-warehouse').value,
            production_date: document.getElementById('po-date').value,
            notes: document.getElementById('po-notes').value
        };

        try {
            const response = await fetch('/api/production-orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                showToast('Orden de producción creada correctamente');
                toggleModal('modal-production');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al crear la orden', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    });

    async function cancelOrder(id) {
        if (!confirm('¿Estás seguro de que deseas cancelar esta orden?')) return;

        try {
            const response = await fetch(`/api/production-orders/${id}/cancel`, {
                method: 'POST',
                headers: { 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                showToast('Orden cancelada correctamente');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al cancelar la orden', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    }
</script>
@endpush
@endsection
