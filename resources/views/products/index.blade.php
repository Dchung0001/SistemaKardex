@extends('layouts.app')

@section('title', 'Gestión de Productos')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-4 md:p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Lista de Productos</h3>
            <p class="text-xs text-slate-500">Administra tus insumos y productos terminados</p>
        </div>
        <button class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i>
            Nuevo Producto
        </button>
    </div>
    
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-left min-w-[800px]">
            <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4 font-semibold">Código</th>
                    <th class="px-6 py-4 font-semibold">Nombre</th>
                    <th class="px-6 py-4 font-semibold">Tipo</th>
                    <th class="px-6 py-4 font-semibold">U. Medida</th>
                    <th class="px-6 py-4 font-semibold text-right">Precio</th>
                    <th class="px-6 py-4 font-semibold text-center">Almacén / Ubicación</th>
                    <th class="px-6 py-4 font-semibold text-center">Stock Total</th>
                    <th class="px-6 py-4 font-semibold text-center">Estado</th>
                    <th class="px-6 py-4 font-semibold text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($products as $product)
                <tr class="hover:bg-blue-50/30 transition-colors {{ !$product->is_active ? 'opacity-60 grayscale-[0.5]' : '' }}">
                    <td class="px-6 py-4 font-mono font-medium text-blue-600">{{ $product->code }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $product->name }}</div>
                        <div class="text-xs text-slate-500 truncate max-w-xs">{{ $product->description }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $product->productType->code == 'INPUT' ? 'bg-orange-100 text-orange-700' : 'bg-purple-100 text-purple-700' }}">
                            {{ $product->productType->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $product->unit_of_measure }}</td>
                    <td class="px-6 py-4 text-slate-800 font-bold text-right">S/ {{ number_format($product->price, 2) }}</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap justify-center gap-1">
                            @forelse($product->stock->where('quantity', '>', 0) as $s)
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[10px] font-bold border border-slate-200">
                                    {{ $s->warehouse->name }}: {{ number_format($s->quantity, 0) }}
                                </span>
                            @empty
                                <span class="text-[10px] text-slate-400 italic">Sin stock</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-bold {{ $product->total_stock < $product->minimum_stock ? 'text-red-600' : 'text-slate-700' }}">
                            {{ number_format($product->total_stock, 2) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $product->is_active ? 'ACTIVO' : 'INACTIVO' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">
                            <button onclick="editProduct({{ $product->id }})" class="p-2 text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></button>
                            <button onclick="deleteProduct({{ $product->id }})" class="p-2 text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $products->links() }}
    </div>
</div>

<!-- Modal Producto -->
<div id="modal-product" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-xl mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <!-- Header -->
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800" id="modal-title">Nuevo Producto</h3>
                <button onclick="toggleModal('modal-product')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Form -->
            <form id="product-form" class="mt-6 space-y-4">
                <input type="hidden" id="product-id">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Código</label>
                        <input type="text" id="p-code" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Tipo de Producto</label>
                        <select id="p-type" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                            @foreach($productTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nombre</label>
                        <input type="text" id="p-name" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">U. Medida</label>
                        <input type="text" id="p-unit" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" placeholder="Kg, Unid, etc" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Precio</label>
                        <input type="number" step="0.01" id="p-price" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Stock Mínimo</label>
                        <input type="number" step="0.01" id="p-min-stock" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <!-- Sección Creación: Stock Inicial -->
                    <div class="col-span-2 md:col-span-1 section-initial-stock">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Almacén Inicial</label>
                        <select id="p-warehouse" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                            <option value="">-- Seleccionar --</option>
                            @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 md:col-span-1 section-initial-stock">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Stock Inicial</label>
                        <input type="number" step="0.01" id="p-initial-stock" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" value="0">
                    </div>
                    <!-- Sección Edición: Ubicaciones Actuales -->
                    <div class="col-span-2 section-current-stock hidden">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Ubicaciones Actuales</label>
                        <div id="p-locations-list" class="flex flex-wrap gap-2 p-3 bg-slate-50 rounded-xl border border-slate-200 min-h-[42px]">
                            <!-- Se llena por JS -->
                        </div>
                    </div>
                    @if(auth()->user()->isAdmin())
                    <div class="col-span-2 md:col-span-1 py-4">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" id="p-active" class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300" checked>
                            <span class="text-sm font-bold text-slate-700 group-hover:text-blue-600 transition-colors">Producto Activo</span>
                        </label>
                    </div>
                    @else
                    <input type="hidden" id="p-active" value="1">
                    @endif
                    <div class="col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción</label>
                        <textarea id="p-description" rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"></textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-product')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const productForm = document.getElementById('product-form');
    const modalTitle = document.getElementById('modal-title');
    const btnNewProduct = document.querySelector('button[class*="bg-blue-600"]');

    // Open Modal for New Product
    btnNewProduct.addEventListener('click', () => {
        productForm.reset();
        document.getElementById('product-id').value = '';
        document.getElementById('p-code').disabled = false;
        
        // Mostrar sección de stock inicial
        document.querySelectorAll('.section-initial-stock').forEach(el => el.classList.remove('hidden'));
        document.querySelector('.section-current-stock').classList.add('hidden');
        
        modalTitle.innerText = 'Nuevo Producto';
        toggleModal('modal-product');
    });

    // Handle Form Submit
    productForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('product-id').value;
        const data = {
            product_type_id: document.getElementById('p-type').value,
            code: document.getElementById('p-code').value,
            name: document.getElementById('p-name').value,
            unit_of_measure: document.getElementById('p-unit').value,
            price: document.getElementById('p-price').value,
            minimum_stock: document.getElementById('p-min-stock').value,
            description: document.getElementById('p-description').value,
            warehouse_id: document.getElementById('p-warehouse').value,
            initial_stock: document.getElementById('p-initial-stock').value,
            is_active: document.getElementById('p-active').type === 'checkbox' ? (document.getElementById('p-active').checked ? 1 : 0) : document.getElementById('p-active').value
        };

        const url = id ? `/api/products/${id}` : '/api/products';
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
                showToast(id ? 'Producto actualizado correctamente' : 'Producto creado correctamente');
                toggleModal('modal-product');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al procesar la solicitud', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    });

    // Edit Product Function
    async function editProduct(id) {
        try {
            const response = await fetch(`/api/products/${id}`);
            const product = await response.json();

            document.getElementById('product-id').value = product.id;
            document.getElementById('p-type').value = product.product_type_id;
            document.getElementById('p-code').value = product.code;
            document.getElementById('p-code').disabled = true;
            document.getElementById('p-name').value = product.name;
            document.getElementById('p-unit').value = product.unit_of_measure;
            document.getElementById('p-price').value = product.price;
            document.getElementById('p-min-stock').value = product.minimum_stock;
            document.getElementById('p-description').value = product.description || '';
            if (document.getElementById('p-active').type === 'checkbox') {
                document.getElementById('p-active').checked = product.is_active;
            } else {
                document.getElementById('p-active').value = product.is_active ? 1 : 0;
            }

            // Ocultar sección de stock inicial al editar y mostrar ubicaciones
            document.querySelectorAll('.section-initial-stock').forEach(el => el.classList.add('hidden'));
            
            const locationsContainer = document.querySelector('.section-current-stock');
            const locationsList = document.getElementById('p-locations-list');
            locationsList.innerHTML = '';
            
            const stocksWithQty = product.stock.filter(s => parseFloat(s.quantity) > 0);
            
            if (stocksWithQty.length > 0) {
                stocksWithQty.forEach(s => {
                    const badge = document.createElement('span');
                    badge.className = 'px-3 py-1 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-700 shadow-sm';
                    badge.innerHTML = `<i class="fas fa-warehouse text-blue-500 mr-1.5"></i> ${s.warehouse.name}: <span class="text-blue-600">${parseFloat(s.quantity).toLocaleString()}</span>`;
                    locationsList.appendChild(badge);
                });
            } else {
                locationsList.innerHTML = '<span class="text-xs text-slate-400 italic py-1">Sin existencias en ningún almacén</span>';
            }
            
            locationsContainer.classList.remove('hidden');

            modalTitle.innerText = 'Editar Producto';
            toggleModal('modal-product');
        } catch (error) {
            showToast('Error al cargar datos del producto', 'error');
        }
    }

    // Delete Product Function
    async function deleteProduct(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar este producto?')) return;

        try {
            const response = await fetch(`/api/products/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                showToast('Producto eliminado correctamente');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al eliminar el producto', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    }
</script>
@endpush
@endsection
