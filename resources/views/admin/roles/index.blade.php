@extends('layouts.app')

@section('title', 'Roles y Permisos')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Roles del Sistema</h3>
            <p class="text-xs text-slate-500">Define los niveles de acceso y sus permisos correspondientes</p>
        </div>
        <button onclick="openCreateRoleModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Nuevo Rol
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Nombre del Rol</th>
                    <th class="px-6 py-4 font-semibold">Descripción</th>
                    <th class="px-6 py-4 font-semibold text-center">Estado</th>
                    <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($roles as $role)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800 flex items-center gap-2">
                            <i class="fas fa-user-shield text-blue-500"></i>
                            {{ $role->name }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-500">{{ $role->description ?? 'Sin descripción' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $role->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $role->is_active ? 'ACTIVO' : 'INACTIVO' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <button onclick="editRole({{ $role->id }})" class="p-2 text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteRole({{ $role->id }})" class="p-2 text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Rol -->
<div id="modal-role" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-2xl mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800" id="role-modal-title">Nuevo Rol</h3>
                <button onclick="toggleModal('modal-role')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="role-form" class="mt-6 space-y-4">
                <input type="hidden" id="role-id">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nombre del Rol</label>
                        <input type="text" id="role-name" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción</label>
                        <input type="text" id="role-description" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500">
                    </div>
                    
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 border-b border-slate-100 pb-1">Permisos</label>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach([
                                'users' => 'Usuarios',
                                'roles' => 'Roles',
                                'products' => 'Productos',
                                'warehouses' => 'Almacenes',
                                'formulas' => 'Fórmulas',
                                'production' => 'Producción',
                                'inventory' => 'Movimientos',
                                'reports' => 'Reportes'
                            ] as $key => $label)
                            <label class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors group">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                                <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-role')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md">Guardar Rol</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const roleForm = document.getElementById('role-form');
    const roleModalTitle = document.getElementById('role-modal-title');

    function openCreateRoleModal() {
        roleForm.reset();
        document.getElementById('role-id').value = '';
        roleModalTitle.innerText = 'Nuevo Rol';
        toggleModal('modal-role');
    }

    roleForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('role-id').value;
        const selectedPermissions = Array.from(document.querySelectorAll('input[name="permissions[]"]:checked')).map(cb => cb.value);
        
        const data = {
            name: document.getElementById('role-name').value,
            description: document.getElementById('role-description').value,
            permissions: selectedPermissions,
            is_active: true
        };

        const url = id ? `/api/roles/${id}` : '/api/roles';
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
                showToast(id ? 'Rol actualizado' : 'Rol creado');
                toggleModal('modal-role');
                setTimeout(() => location.reload(), 1000);
            } else {
                const error = await response.json();
                showToast(error.message || 'Error', 'error');
            }
        } catch (e) { showToast('Error de red', 'error'); }
    });

    async function editRole(id) {
        try {
            const response = await fetch(`/api/roles/${id}`);
            const role = await response.json();
            
            document.getElementById('role-id').value = role.id;
            document.getElementById('role-name').value = role.name;
            document.getElementById('role-description').value = role.description || '';
            
            // Reset and set checkboxes
            document.querySelectorAll('input[name="permissions[]"]').forEach(cb => {
                cb.checked = role.permissions && role.permissions.includes(cb.value);
            });

            roleModalTitle.innerText = 'Editar Rol';
            toggleModal('modal-role');
        } catch (e) { showToast('Error al cargar', 'error'); }
    }

    async function deleteRole(id) {
        if (!confirm('¿Eliminar este rol?')) return;
        try {
            const response = await fetch(`/api/roles/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Accept': 'application/json', 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                }
            });
            if (response.ok) {
                showToast('Rol eliminado');
                setTimeout(() => location.reload(), 1000);
            } else {
                const error = await response.json();
                showToast(error.message, 'error');
            }
        } catch (e) { showToast('Error', 'error'); }
    }
</script>
@endpush
@endsection
