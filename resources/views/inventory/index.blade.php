@extends('layouts.app')

@section('title', 'Kardex - Movimientos de Inventario')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Historial de Movimientos</h3>
            <p class="text-xs text-slate-500">Consulta de entradas, salidas y saldos por producto</p>
        </div>
        <div class="flex gap-2">
            <button class="bg-white border border-blue-200 text-blue-600 px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-50 transition-all flex items-center gap-2">
                <i class="fas fa-filter"></i> Filtrar
            </button>
            <button onclick="openTransferModal()" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
                <i class="fas fa-exchange-alt"></i> Transferir
            </button>
            <button onclick="openAdjustmentModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> Ajuste Manual
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Fecha</th>
                    <th class="px-6 py-4 font-semibold">Producto</th>
                    <th class="px-6 py-4 font-semibold">Almacén</th>
                    <th class="px-6 py-4 font-semibold">Tipo</th>
                    <th class="px-6 py-4 font-semibold">Motivo</th>
                    <th class="px-6 py-4 font-semibold text-right">Cant.</th>
                    <th class="px-6 py-4 font-semibold text-right">Saldo</th>
                    <th class="px-6 py-4 font-semibold">Referencia</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($movements as $movement)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4 text-slate-500">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $movement->product?->name ?? 'N/A' }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ $movement->product->code }}</div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $movement->warehouse?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="flex items-center gap-1 font-bold {{ $movement->movement_type == 'entry' ? 'text-green-600' : 'text-red-600' }}">
                            <i class="fas {{ $movement->movement_type == 'entry' ? 'fa-arrow-down' : 'fa-arrow-up' }} text-[10px]"></i>
                            {{ $movement->movement_type == 'entry' ? 'Entrada' : 'Salida' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs px-2 py-0.5 bg-slate-100 text-slate-600 rounded capitalize">{{ $movement->movement_reason }}</span>
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-slate-700">{{ number_format($movement->quantity, 2) }}</td>
                    <td class="px-6 py-4 text-right font-bold text-slate-900">{{ number_format($movement->new_stock, 2) }}</td>
                    <td class="px-6 py-4">
                        @if($movement->reference_id)
                            <span class="text-[10px] font-mono bg-blue-50 text-blue-600 px-2 py-1 rounded">
                                {{ class_basename($movement->reference_type) }} #{{ $movement->reference_id }}
                            </span>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                        <i class="fas fa-exchange-alt mb-2 text-3xl"></i>
                        <p>No se han registrado movimientos aún.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($movements->hasPages())
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $movements->links() }}
    </div>
    @endif
</div>

<!-- Modal Movimiento Manual -->
<div id="modal-inventory" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-lg mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">Registrar Movimiento Manual</h3>
                <button onclick="toggleModal('modal-inventory')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="inventory-form" class="mt-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Producto</label>
                    <select id="inv-product" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén</label>
                    <select id="inv-warehouse" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tipo</label>
                        <select id="inv-type" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                            <option value="entry">Entrada (+)</option>
                            <option value="exit">Salida (-)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Cantidad</label>
                        <input type="number" step="0.01" id="inv-quantity" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Motivo / Concepto</label>
                    <select id="inv-reason" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        <option value="adjustment">Ajuste de Inventario</option>
                        <option value="purchase">Compra (Entrada)</option>
                        <option value="sale">Venta (Salida)</option>
                        <option value="waste">Mermas / Desperdicio</option>
                        <option value="return">Devolución</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Notas / Motivo Detallado</label>
                    <textarea id="inv-notes" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" placeholder="Ej: Ajuste por inventario anual, pérdida de material..."></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-inventory')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Transferencia -->
<div id="modal-transfer" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-xl mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800">Transferencia entre Almacenes</h3>
                <button onclick="toggleModal('modal-transfer')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="transfer-form" class="mt-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Producto a Transferir</label>
                    <select id="tr-product" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén Origen</label>
                        <select id="tr-source" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén Destino</label>
                        <select id="tr-target" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Cantidad</label>
                    <input type="number" step="0.01" id="tr-quantity" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Notas / Motivo</label>
                    <textarea id="tr-notes" rows="2" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-transfer')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-purple-200">Ejecutar Transferencia</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openAdjustmentModal() {
        const form = document.getElementById('inventory-form');
        if (form) form.reset();
        toggleModal('modal-inventory');
    }

    function openTransferModal() {
        const form = document.getElementById('transfer-form');
        if (form) form.reset();
        toggleModal('modal-transfer');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const inventoryForm = document.getElementById('inventory-form');
        if (inventoryForm) {
            inventoryForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const data = {
                    product_id: document.getElementById('inv-product').value,
                    warehouse_id: document.getElementById('inv-warehouse').value,
                    movement_type: document.getElementById('inv-type').value,
                    movement_reason: document.getElementById('inv-reason').value,
                    quantity: document.getElementById('inv-quantity').value,
                    notes: document.getElementById('inv-notes').value,
                    movement_date: new Date().toISOString()
                };

                try {
                    const response = await fetch('/api/inventory-movements', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(data)
                    });

                    if (response.ok) {
                        showToast('Movimiento registrado correctamente');
                        toggleModal('modal-inventory');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        const errorData = await response.json();
                        showToast(errorData.message || 'Error al registrar el movimiento', 'error');
                    }
                } catch (error) {
                    showToast('Error de red al conectar con el servidor', 'error');
                }
            });
        }

        const transferForm = document.getElementById('transfer-form');
        if (transferForm) {
            transferForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const data = {
                    product_id: document.getElementById('tr-product').value,
                    source_warehouse_id: document.getElementById('tr-source').value,
                    target_warehouse_id: document.getElementById('tr-target').value,
                    quantity: document.getElementById('tr-quantity').value,
                    notes: document.getElementById('tr-notes').value
                };

                try {
                    const response = await fetch('/api/inventory-movements/transfer', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(data)
                    });

                    if (response.ok) {
                        showToast('Transferencia realizada correctamente');
                        toggleModal('modal-transfer');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        const errorData = await response.json();
                        showToast(errorData.message || 'Error al realizar la transferencia', 'error');
                    }
                } catch (error) {
                    showToast('Error de red al conectar con el servidor', 'error');
                }
            });
        }
    });
</script>
@endpush
@endsection
