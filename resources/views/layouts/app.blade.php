<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kardex Pro - Gestión de Almacén</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .sidebar-link:hover {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }
        .modal {
            transition: opacity 0.25s ease;
        }
        body.modal-active {
            overflow-x: hidden;
            overflow-y: hidden !important;
        }
        .toast {
            animation: slideIn 0.3s ease-out forwards;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .bell-ring {
            animation: ring 2s ease infinite;
            transform-origin: 50% 0%;
        }
        @keyframes ring {
            0% { transform: rotate(0); }
            10% { transform: rotate(15deg); }
            20% { transform: rotate(-15deg); }
            30% { transform: rotate(10deg); }
            40% { transform: rotate(-10deg); }
            50% { transform: rotate(0); }
            100% { transform: rotate(0); }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900">
    <div class="flex h-screen overflow-hidden relative">
        <!-- Sidebar Overlay (Mobile) -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-30 hidden md:hidden backdrop-blur-sm transition-opacity duration-300 opacity-0"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed md:relative w-64 h-full bg-white shadow-xl flex-shrink-0 z-40 -translate-x-full md:translate-x-0 transition-transform duration-300">
            <div class="p-6 h-full flex flex-col">
                <div class="flex items-center justify-between gap-2 text-blue-600 mb-8">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-boxes-stacked text-3xl"></i>
                        <span class="text-xl font-bold tracking-tight text-slate-800 uppercase">Kardex<span class="text-blue-600">Pro</span></span>
                    </div>
                    <button id="btn-close-sidebar" class="p-2 text-slate-400 hover:text-slate-600 md:hidden">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <nav class="space-y-1 flex-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('dashboard*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-chart-line w-5"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                    @if(auth()->user()?->hasPermission('products') || auth()->user()?->hasPermission('warehouses') || auth()->user()?->hasPermission('formulas'))
                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Gestión</div>
                    
                    @if(auth()->user()?->hasPermission('products'))
                    <a href="{{ route('products.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('products*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-box w-5"></i>
                        <span class="font-medium">Productos</span>
                    </a>
                    @endif
                    
                    @if(auth()->user()?->hasPermission('warehouses'))
                    <a href="{{ route('warehouses.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('warehouses*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-warehouse w-5"></i>
                        <span class="font-medium">Almacenes</span>
                    </a>
                    @endif

                    @if(auth()->user()?->hasPermission('formulas'))
                    <a href="{{ route('formulas.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('formulas*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-flask w-5"></i>
                        <span class="font-medium">Fórmulas</span>
                    </a>
                    @endif
                    @endif

                    @if(auth()->user()?->hasPermission('production') || auth()->user()?->hasPermission('inventory'))
                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Operaciones</div>

                    @if(auth()->user()?->hasPermission('production'))
                    <a href="{{ route('production.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('production*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-industry w-5"></i>
                        <span class="font-medium">Producción</span>
                    </a>
                    @endif

                    @if(auth()->user()?->hasPermission('inventory'))
                    <a href="{{ route('inventory.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('inventory*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-exchange-alt w-5"></i>
                        <span class="font-medium">Movimientos</span>
                    </a>
                    @endif
                    @endif

                    @if(auth()->user()?->hasPermission('reports'))
                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Análisis</div>

                    <a href="{{ route('reports.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('reports*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-file-invoice w-5"></i>
                        <span class="font-medium">Reportes</span>
                    </a>
                    @endif

                    @if(auth()->user()?->hasPermission('users') || auth()->user()?->hasPermission('roles'))
                    <div class="pt-4 pb-2 px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Configuración</div>

                    @if(auth()->user()?->hasPermission('users'))
                    <a href="{{ route('users.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('admin/users*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-users w-5"></i>
                        <span class="font-medium">Usuarios</span>
                    </a>
                    @endif

                    @if(auth()->user()?->hasPermission('roles'))
                    <a href="{{ route('roles.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-slate-600 transition-all rounded-r-lg @if(Request::is('admin/roles*')) bg-blue-50 text-blue-600 border-l-4 border-blue-600 @endif">
                        <i class="fas fa-user-shield w-5"></i>
                        <span class="font-medium">Roles y Permisos</span>
                    </a>
                    @endif
                    @endif
                </nav>
                
                <div class="mt-auto pt-6 border-t border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                            {{ substr(auth()->user()?->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()?->name ?? 'Invitado' }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()?->role?->name ?? 'Usuario' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Header -->
            <header class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-4 md:px-8 bg-white/80 backdrop-blur-md sticky top-0 z-20">
                <div class="flex items-center gap-4">
                    <button id="btn-open-sidebar" class="p-2 text-slate-400 hover:text-blue-600 transition-all md:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-lg md:text-xl font-bold text-slate-800 truncate">@yield('title', 'Dashboard')</h2>
                </div>
                
                <div class="flex items-center gap-2 md:gap-4">
                    <!-- Notifications -->
                    <div class="relative" id="notification-wrapper">
                        <button id="btn-notifications" class="p-2 text-slate-400 hover:text-blue-600 transition-all relative">
                            <i class="far fa-bell text-lg md:text-xl"></i>
                            <span id="notification-badge" class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[10px] flex items-center justify-center rounded-full font-bold hidden border-2 border-white">0</span>
                        </button>
                        
                        <!-- Dropdown -->
                        <div id="notification-dropdown" class="absolute right-0 mt-2 w-72 md:w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 hidden z-50 transform origin-top-right transition-all scale-95 opacity-0">
                            <div class="px-4 py-2 border-b border-slate-50 flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Órdenes Pendientes</span>
                                <span id="notification-count-text" class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 rounded-full font-bold">0</span>
                            </div>
                            <div id="notification-list" class="max-h-96 overflow-y-auto">
                                <!-- Se llena por JS -->
                                <div class="p-8 text-center">
                                    <i class="fas fa-check-circle text-green-100 text-4xl mb-2"></i>
                                    <p class="text-xs text-slate-400">¡Todo al día! No hay órdenes pendientes.</p>
                                </div>
                            </div>
                            <div class="px-4 py-2 border-t border-slate-50">
                                <a href="/production" class="text-[10px] font-bold text-blue-600 hover:text-blue-700 block text-center uppercase tracking-widest">Ver toda la producción</a>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-slate-600 hover:text-red-600 md:hover:text-slate-900 transition-colors flex items-center gap-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="text-sm font-medium hidden md:inline">Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-4 md:p-8">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center gap-3 text-sm">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
            
            <!-- Toast Container -->
            <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>
        </main>
    </div>

    <script>
        // Global Utility Functions for CRUD
        async function fetchNotifications() {
            try {
                const response = await fetch('/production/pending/list');
                const orders = await response.json();
                
                const badge = document.getElementById('notification-badge');
                const countText = document.getElementById('notification-count-text');
                const list = document.getElementById('notification-list');
                
                const count = orders.length;
                
                if (count > 0) {
                    badge.innerText = count;
                    badge.classList.remove('hidden');
                    countText.innerText = count;
                    
                    // Add ringing animation to bell
                    document.querySelector('#btn-notifications i').classList.add('bell-ring');
                    
                    // Show toast alert on first load if there are pending orders
                    if (!sessionStorage.getItem('alerted_pending')) {
                        const pendingCount = orders.filter(o => o.status === 'pending').length;
                        const inProgressCount = orders.filter(o => o.status === 'in_progress').length;
                        
                        let msg = `Hay ${count} órdenes requiriendo atención.`;
                        if (pendingCount > 0 && inProgressCount > 0) {
                            msg = `Hay ${pendingCount} órdenes pendientes y ${inProgressCount} en proceso.`;
                        } else if (pendingCount > 0) {
                            msg = `Hay ${pendingCount} órdenes pendientes de iniciar.`;
                        } else if (inProgressCount > 0) {
                            msg = `Hay ${inProgressCount} órdenes en proceso de producción.`;
                        }
                        
                        showToast(msg, 'info');
                        sessionStorage.setItem('alerted_pending', 'true');
                    }
                    
                    list.innerHTML = orders.map(order => {
                        const isPending = order.status === 'pending';
                        const statusLabel = isPending ? 'PENDIENTE' : 'EN PROCESO';
                        const statusColor = isPending ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700';
                        
                        return `
                            <a href="/production" class="block px-4 py-3 hover:bg-slate-50 transition-colors border-b border-slate-50">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full ${isPending ? 'bg-amber-100 text-amber-600' : 'bg-blue-100 text-blue-600'} flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas ${isPending ? 'fa-clock' : 'fa-spinner fa-spin'} text-xs"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between items-start mb-0.5">
                                            <p class="text-[11px] font-bold text-slate-800 truncate">${order.order_number}</p>
                                            <span class="text-[8px] font-black px-1.5 py-0.5 rounded ${statusColor}">${statusLabel}</span>
                                        </div>
                                        <p class="text-[10px] text-slate-500 truncate">${order.product?.name || 'Desconocido'}</p>
                                        <p class="text-[9px] text-blue-500 font-bold mt-0.5">Cant: ${parseFloat(order.quantity_to_produce).toLocaleString()}</p>
                                    </div>
                                </div>
                            </a>
                        `;
                    }).join('');
                } else {
                    badge.classList.add('hidden');
                    countText.innerText = '0';
                    document.querySelector('#btn-notifications i').classList.remove('bell-ring');
                    list.innerHTML = `
                        <div class="p-8 text-center">
                            <i class="fas fa-check-circle text-green-100 text-4xl mb-2"></i>
                            <p class="text-xs text-slate-400">¡Todo al día! No hay órdenes pendientes.</p>
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error fetching notifications:', error);
            }
        }

        // Initialize notifications
        document.addEventListener('DOMContentLoaded', () => {
            fetchNotifications();
            // Optional: Auto-refresh every 2 minutes
            setInterval(fetchNotifications, 120000);
        });

        // Sidebar Responsivo
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const btnOpen = document.getElementById('btn-open-sidebar');
        const btnClose = document.getElementById('btn-close-sidebar');

        function toggleSidebar() {
            const isOpen = !sidebar.classList.contains('-translate-x-full');
            
            if (isOpen) {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            } else {
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                    overlay.classList.add('opacity-100');
                    sidebar.classList.remove('-translate-x-full');
                }, 10);
            }
        }

        btnOpen.addEventListener('click', toggleSidebar);
        btnClose.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Ajustar sidebar al cambiar tamaño de pantalla
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden', 'opacity-0');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });

        // Toggle Notifications
        const btnNotifications = document.getElementById('btn-notifications');
        const dropdownNotifications = document.getElementById('notification-dropdown');

        btnNotifications.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = dropdownNotifications.classList.contains('hidden');
            
            if (isHidden) {
                dropdownNotifications.classList.remove('hidden');
                setTimeout(() => {
                    dropdownNotifications.classList.remove('opacity-0', 'scale-95');
                    dropdownNotifications.classList.add('opacity-100', 'scale-100');
                }, 10);
            } else {
                dropdownNotifications.classList.add('opacity-0', 'scale-95');
                dropdownNotifications.classList.remove('opacity-100', 'scale-100');
                setTimeout(() => dropdownNotifications.classList.add('hidden'), 200);
            }
        });

        document.addEventListener('click', () => {
            if (dropdownNotifications && !dropdownNotifications.classList.contains('hidden')) {
                dropdownNotifications.classList.add('opacity-0', 'scale-95');
                dropdownNotifications.classList.remove('opacity-100', 'scale-100');
                setTimeout(() => dropdownNotifications.classList.add('hidden'), 200);
            }
        });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            let bgColor = 'bg-green-600';
            let icon = 'fa-check-circle';
            
            if (type === 'error') {
                bgColor = 'bg-red-600';
                icon = 'fa-exclamation-circle';
            } else if (type === 'info') {
                bgColor = 'bg-blue-600';
                icon = 'fa-info-circle';
            }
            
            toast.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 toast min-w-[300px]`;
            toast.innerHTML = `
                <i class="fas ${icon}"></i>
                <div class="flex-1 font-medium">${message}</div>
                <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(toast);
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.classList.add('opacity-0');
                    toast.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 5000);
        }

        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            if (!modal) return;
            
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const activeModals = document.querySelectorAll('.modal:not(.opacity-0)');
                activeModals.forEach(modal => toggleModal(modal.id));
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
