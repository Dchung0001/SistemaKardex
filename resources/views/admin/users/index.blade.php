@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Lista de Usuarios</h3>
            <p class="text-xs text-slate-500">Administra el acceso del personal al sistema</p>
        </div>
        <button onclick="openCreateUserModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
            <i class="fas fa-user-plus"></i>
            Nuevo Usuario
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Usuario</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Rol</th>
                    <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($users as $user)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="font-bold text-slate-800">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold text-[10px] uppercase border border-slate-200">
                            {{ $user->role?->name ?? 'Sin Rol' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <button onclick="editUser({{ $user->id }})" class="p-2 text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></button>
                            @if(auth()->id() !== $user->id)
                            <button onclick="deleteUser({{ $user->id }})" class="p-2 text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-100 bg-slate-50/30">
        {{ $users->links() }}
    </div>
</div>

<!-- Modal Usuario -->
<div id="modal-user" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800" id="user-modal-title">Nuevo Usuario</h3>
                <button onclick="toggleModal('modal-user')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="user-form" class="mt-6 space-y-4">
                <input type="hidden" id="user-id">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nombre Completo</label>
                    <input type="text" id="user-name" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email</label>
                    <input type="email" id="user-email" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" required>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Rol</label>
                    <select id="user-role" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" required>
                        <option value="">-- Seleccionar Rol --</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Contraseña</label>
                    <input type="password" id="user-password" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500" placeholder="Mín. 8 caracteres">
                    <p id="password-hint" class="text-[10px] text-slate-400 mt-1 hidden italic">Deja en blanco para no cambiar</p>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-user')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const userForm = document.getElementById('user-form');
    const userModalTitle = document.getElementById('user-modal-title');
    const passwordHint = document.getElementById('password-hint');

    function openCreateUserModal() {
        userForm.reset();
        document.getElementById('user-id').value = '';
        document.getElementById('user-password').required = true;
        passwordHint.classList.add('hidden');
        userModalTitle.innerText = 'Nuevo Usuario';
        toggleModal('modal-user');
    }

    userForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('user-id').value;
        const data = {
            name: document.getElementById('user-name').value,
            email: document.getElementById('user-email').value,
            role_id: document.getElementById('user-role').value,
        };

        const password = document.getElementById('user-password').value;
        if (password) data.password = password;

        const url = id ? `/api/users/${id}` : '/api/users';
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
                showToast(id ? 'Usuario actualizado' : 'Usuario creado');
                toggleModal('modal-user');
                setTimeout(() => location.reload(), 1000);
            } else {
                const error = await response.json();
                showToast(error.message || 'Error', 'error');
            }
        } catch (e) { showToast('Error de red', 'error'); }
    });

    async function editUser(id) {
        try {
            const response = await fetch(`/api/users/${id}`);
            const user = await response.json();
            
            document.getElementById('user-id').value = user.id;
            document.getElementById('user-name').value = user.name;
            document.getElementById('user-email').value = user.email;
            document.getElementById('user-role').value = user.role_id;
            document.getElementById('user-password').required = false;
            document.getElementById('user-password').value = '';
            passwordHint.classList.remove('hidden');

            userModalTitle.innerText = 'Editar Usuario';
            toggleModal('modal-user');
        } catch (e) { showToast('Error al cargar', 'error'); }
    }

    async function deleteUser(id) {
        if (!confirm('¿Eliminar este usuario?')) return;
        try {
            const response = await fetch(`/api/users/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Accept': 'application/json', 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
                }
            });
            if (response.ok) {
                showToast('Usuario eliminado');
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
