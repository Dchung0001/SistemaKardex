<!-- Modal Fórmula -->
<div id="modal-formula" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
    <div class="modal-overlay absolute w-full h-full bg-slate-900/50 backdrop-blur-sm"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-3xl mx-auto rounded-2xl shadow-2xl z-50 overflow-y-auto max-h-[90vh]">
        <div class="modal-content py-6 text-left px-8">
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <h3 class="text-xl font-bold text-slate-800" id="f-modal-title">Nueva Fórmula</h3>
                <button onclick="toggleModal('modal-formula')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="formula-form" class="mt-6 space-y-4">
                <input type="hidden" id="formula-id">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Código de Fórmula</label>
                        <input type="text" id="f-code" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Nombre</label>
                        <input type="text" id="f-name" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Producto Terminado</label>
                        <select id="f-product" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                            <option value="">Seleccione un producto...</option>
                            @foreach($finishedProducts as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->unit_of_measure }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Rendimiento (Cant. a producir)</label>
                        <input type="number" step="0.01" id="f-yield" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" required>
                    </div>
                </div>

                <div class="pt-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-sm font-bold text-slate-700 uppercase tracking-wide">Insumos y Materiales</h4>
                        <button type="button" onclick="addIngredientRow()" class="text-blue-600 hover:text-blue-700 text-xs font-bold flex items-center gap-1">
                            <i class="fas fa-plus-circle"></i> Agregar Insumo
                        </button>
                    </div>
                    <div id="ingredients-container" class="space-y-3">
                        <!-- Ingredient rows dynamic -->
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-formula')" class="px-6 py-2 rounded-lg text-slate-500 font-bold text-sm hover:bg-slate-100 transition-all">Cancelar</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-bold text-sm transition-all shadow-md shadow-blue-200">Guardar Fórmula</button>
                </div>
            </form>
        </div>
    </div>
</div>
