@extends('layouts.app')

@section('title', 'Almacenes')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
    @foreach($warehouses as $warehouse)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 bg-slate-50/50">
            <div class="flex justify-between items-start mb-4">
                <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                    <i class="fas fa-warehouse text-xl"></i>
                </div>
                <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $warehouse->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $warehouse->is_active ? 'AC' : 'IN' }}
                </span>
            </div>
            <h3 class="text-xl font-bold text-slate-800">{{ $warehouse->name }}</h3>
            <p class="text-xs font-mono text-blue-600 font-bold mb-2">{{ $warehouse->code }}</p>
            <p class="text-xs text-slate-500 mb-4">{{ $warehouse->description }}</p>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <i class="fas fa-map-marker-alt"></i>
                {{ $warehouse->location }}
            </div>
        </div>
        
        <div class="p-6 flex-1">
            <h4 class="text-xs uppercase font-bold text-slate-400 tracking-widest mb-4">Stock Resumen</h4>
            <div class="space-y-3">
                @php
                    $stockItems = $warehouse->stock()->with('product')->where('quantity', '>', 0)->take(5)->get();
                @endphp
                @forelse($stockItems as $item)
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-600 truncate mr-2">{{ $item->product->name }}</span>
                    <span class="font-bold text-slate-800">{{ number_format($item->quantity, 0) }}</span>
                </div>
                @empty
                <p class="text-center text-slate-400 text-xs py-4">Sin stock disponible</p>
                @endforelse
                
                @if($warehouse->stock()->where('quantity', '>', 0)->count() > 5)
                <p class="text-[10px] text-blue-500 font-bold text-center mt-2">+ {{ $warehouse->stock()->where('quantity', '>', 0)->count() - 5 }} productos más</p>
                @endif
            </div>
        </div>

        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between">
            <a href="/warehouses/{{ $warehouse->id }}/inventory" class="text-blue-600 text-xs font-bold hover:underline">Ver Inventario Completo</a>
            <div class="flex gap-2">
                <button onclick="editWarehouse({{ $warehouse->id }})" class="text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></button>
                <button onclick="deleteWarehouse({{ $warehouse->id }})" class="text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Add New Warehouse Card -->
    <div onclick="openNewWarehouseModal()" class="border-2 border-dashed border-slate-200 rounded-2xl flex flex-col items-center justify-center p-8 hover:bg-slate-50 transition-all group cursor-pointer">
        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-blue-50 group-hover:text-blue-600 transition-all mb-4">
            <i class="fas fa-plus text-2xl"></i>
        </div>
        <p class="font-bold text-slate-400 group-hover:text-blue-600">Crear Almacén</p>
    </div>
</div>

<!-- Modal Almacén -->
<div id="modal-warehouse" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-lg mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800" id="w-modal-title">Nuevo Almacén</h3>
                <button onclick="toggleModal('modal-warehouse')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="warehouse-form" class="mt-6 space-y-4">
                <input type="hidden" id="warehouse-id">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Código</label>
                    <input type="text" id="w-code" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nombre</label>
                    <input type="text" id="w-name" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Ubicación</label>
                    <input type="text" id="w-location" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción</label>
                    <textarea id="w-description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="w-active" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" checked>
                    <label for="w-active" class="text-sm font-medium text-slate-700">Almacén Activo</label>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-warehouse')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200">Guardar Almacén</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const warehouseForm = document.getElementById('warehouse-form');
    const wModalTitle = document.getElementById('w-modal-title');

    function openNewWarehouseModal() {
        warehouseForm.reset();
        document.getElementById('warehouse-id').value = '';
        document.getElementById('w-code').disabled = false;
        document.getElementById('w-active').checked = true;
        wModalTitle.innerText = 'Nuevo Almacén';
        toggleModal('modal-warehouse');
    }

    warehouseForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('warehouse-id').value;
        const data = {
            code: document.getElementById('w-code').value,
            name: document.getElementById('w-name').value,
            location: document.getElementById('w-location').value,
            description: document.getElementById('w-description').value,
            is_active: document.getElementById('w-active').checked
        };

        const url = id ? `/api/warehouses/${id}` : '/api/warehouses';
        const method = id ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            });

            if (response.ok) {
                showToast(id ? 'Almacén actualizado correctamente' : 'Almacén creado correctamente');
                toggleModal('modal-warehouse');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al procesar la solicitud', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    });

    async function editWarehouse(id) {
        try {
            const response = await fetch(`/api/warehouses/${id}`);
            const warehouse = await response.json();

            document.getElementById('warehouse-id').value = warehouse.id;
            document.getElementById('w-code').value = warehouse.code;
            document.getElementById('w-code').disabled = true;
            document.getElementById('w-name').value = warehouse.name;
            document.getElementById('w-location').value = warehouse.location;
            document.getElementById('w-description').value = warehouse.description || '';
            document.getElementById('w-active').checked = warehouse.is_active;

            wModalTitle.innerText = 'Editar Almacén';
            toggleModal('modal-warehouse');
        } catch (error) {
            showToast('Error al cargar datos del almacén', 'error');
        }
    }

    async function deleteWarehouse(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar este almacén? Esta acción es irreversible si no tiene stock.')) return;

        try {
            const response = await fetch(`/api/warehouses/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                showToast('Almacén eliminado correctamente');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al eliminar el almacén', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    }
</script>
@endpush
@endsection
