@extends('layouts.app')

@section('title', 'Gestión de Fórmulas')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <div>
            <h3 class="font-bold text-slate-800">Recetas de Producción</h3>
            <p class="text-xs text-slate-500">Define los insumos necesarios para cada producto terminado</p>
        </div>
        <button id="btn-new-formula" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all shadow-sm flex items-center gap-2">
            <i class="fas fa-flask"></i>
            Nueva Fórmula
        </button>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 p-6">
@foreach($formulas as $formula)
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition-all overflow-hidden group">
            <div class="p-5 border-b border-slate-50">
                <div class="flex justify-between items-start mb-2">
                    <span class="text-xs font-mono text-blue-600 font-bold bg-blue-50 px-2 py-1 rounded">{{ $formula->code }}</span>
                    <span class="px-2 py-1 rounded-full text-[10px] font-bold {{ $formula->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $formula->is_active ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>
                <h4 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ $formula->name }}</h4>
                <p class="text-xs text-slate-500 mb-4">Produce: <span class="font-bold text-slate-700">{{ number_format($formula->yield_quantity, 2) }} {{ $formula->product->unit_of_measure }}</span></p>
                
                <h5 class="text-[10px] uppercase font-bold text-slate-400 tracking-widest mb-2">Insumos Requeridos</h5>
                <ul class="space-y-2">
                    @foreach($formula->details->take(3) as $detail)
                    <li class="flex justify-between items-center text-xs">
                        <span class="text-slate-600"><i class="fas fa-caret-right text-blue-400 mr-1"></i> {{ $detail->product->name }}</span>
                        <span class="font-bold text-slate-800">{{ number_format($detail->quantity_required, 2) }}</span>
                    </li>
                    @endforeach
                    @if($formula->details->count() > 3)
                    <li class="text-[10px] text-blue-500 font-bold text-center pt-1">+ {{ $formula->details->count() - 3 }} insumos más</li>
                    @endif
                </ul>
            </div>
            <div class="p-4 bg-slate-50 flex justify-between items-center">
                <div class="flex gap-2">
                    <button onclick="editFormula({{ $formula->id }})" class="text-slate-400 hover:text-blue-600 transition-colors"><i class="fas fa-edit"></i></button>
                    <button onclick="deleteFormula({{ $formula->id }})" class="text-slate-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                </div>
                <a href="/formulas/{{ $formula->id }}" class="text-blue-600 text-xs font-bold hover:underline">Ver Detalles <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
        </div>
        @endforeach
    </div>
</div>

@include('formulas.partials.modal')

@push('scripts')
    @include('formulas.partials.scripts')
@endpush
@endsection
