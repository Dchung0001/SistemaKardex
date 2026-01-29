<script>
    const formulaForm = document.getElementById('formula-form');
    const fModalTitle = document.getElementById('f-modal-title');
    const ingredientsContainer = document.getElementById('ingredients-container');
    const btnNewFormula = document.getElementById('btn-new-formula');

    const availableProducts = @json($products);
    const availableWarehouses = @json($warehouses);

    if (btnNewFormula) {
        btnNewFormula.addEventListener('click', () => {
            formulaForm.reset();
            document.getElementById('formula-id').value = '';
            document.getElementById('f-code').disabled = false;
            ingredientsContainer.innerHTML = '';
            addIngredientRow(); // Add first row
            fModalTitle.innerText = 'Nueva Fórmula';
            toggleModal('modal-formula');
        });
    }

    function addIngredientRow(data = null) {
        const div = document.createElement('div');
        div.className = 'ingredient-row grid grid-cols-12 gap-3 items-end bg-slate-50 p-3 rounded-xl border border-slate-100';
        
        let productOptions = availableProducts.map(p => `<option value="${p.id}" ${data && data.product_id == p.id ? 'selected' : ''}>${p.name}</option>`).join('');
        let warehouseOptions = availableWarehouses.map(w => `<option value="${w.id}" ${data && data.warehouse_id == w.id ? 'selected' : ''}>${w.name}</option>`).join('');

        div.innerHTML = `
            <div class="col-span-12 md:col-span-5">
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Insumo</label>
                <select class="ing-product w-full bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
                    ${productOptions}
                </select>
            </div>
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Almacén Origen</label>
                <select class="ing-warehouse w-full bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20" required>
                    ${warehouseOptions}
                </select>
            </div>
            <div class="col-span-10 md:col-span-3">
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Cant. Requerida</label>
                <input type="number" step="0.01" class="ing-quantity w-full bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20" value="${data ? data.quantity_required : ''}" required>
            </div>
            <div class="col-span-2 md:col-span-1 flex justify-center">
                <button type="button" onclick="this.closest('.ingredient-row').remove()" class="text-slate-300 hover:text-red-500 transition-colors py-2">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        ingredientsContainer.appendChild(div);
    }

    formulaForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('formula-id').value;
        
        const details = Array.from(document.querySelectorAll('.ingredient-row')).map(row => ({
            product_id: row.querySelector('.ing-product').value,
            warehouse_id: row.querySelector('.ing-warehouse').value,
            quantity_required: row.querySelector('.ing-quantity').value
        }));

        if (details.length === 0) {
            showToast('Debe agregar al menos un insumo', 'error');
            return;
        }

        const data = {
            product_id: document.getElementById('f-product').value,
            code: document.getElementById('f-code').value,
            name: document.getElementById('f-name').value,
            yield_quantity: document.getElementById('f-yield').value,
            details: details
        };

        const url = id ? `/api/formulas/${id}` : '/api/formulas';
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
                showToast(id ? 'Fórmula actualizada correctamente' : 'Fórmula creada correctamente');
                toggleModal('modal-formula');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al procesar la solicitud', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    });

    async function editFormula(id) {
        try {
            console.log('Loading formula:', id);
            const response = await fetch(`/api/formulas/${id}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }
            
            const formula = await response.json();
            console.log('Formula data:', formula);

            document.getElementById('formula-id').value = formula.id;
            document.getElementById('f-code').value = formula.code;
            document.getElementById('f-code').disabled = true;
            document.getElementById('f-name').value = formula.name;
            document.getElementById('f-product').value = formula.product_id;
            document.getElementById('f-yield').value = formula.yield_quantity;

            ingredientsContainer.innerHTML = '';
            if (formula.details && Array.isArray(formula.details)) {
                formula.details.forEach(detail => addIngredientRow(detail));
            }

            fModalTitle.innerText = 'Editar Fórmula';
            toggleModal('modal-formula');
        } catch (error) {
            console.error('Error loading formula details:', error);
            showToast('Error al cargar datos de la fórmula: ' + error.message, 'error');
        }
    }

    async function deleteFormula(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar esta fórmula?')) return;

        try {
            const response = await fetch(`/api/formulas/${id}`, {
                method: 'DELETE',
                headers: { 
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (response.ok) {
                showToast('Fórmula eliminada correctamente');
                setTimeout(() => location.reload(), 1000);
            } else {
                const errorData = await response.json();
                showToast(errorData.message || 'Error al eliminar la fórmula', 'error');
            }
        } catch (error) {
            showToast('Error de red al conectar con el servidor', 'error');
        }
    }
</script>
