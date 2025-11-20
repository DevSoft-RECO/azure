@extends('layouts.layout')

@section('content')
<div class="p-8 bg-white dark:bg-[#0f172a] text-gray-800 dark:text-gray-100 rounded-2xl shadow-lg max-w-7xl mx-auto">

    {{-- Encabezado --}}
    <div class="flex items-center justify-between mb-6 border-b pb-3 dark:border-gray-700">
        <h1 class="text-2xl font-bold text-[var(--color-azul-marino)] dark:text-[var(--color-verde-cope)]">
            Registro de Consultas Verificados sin Coincidencias
        </h1>
    </div>

    {{-- Filtro por tipo de reporte --}}
<div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl shadow-lg mb-6 border border-gray-200 dark:border-gray-700 flex flex-wrap items-center gap-4">
    
    <div class="flex items-center gap-2">
        <label for="tipo_reporte" class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
            Tipo de Reporte:
        </label>
        <select id="tipo_reporte"
            class="border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-[var(--color-azul-marino)] focus:border-[var(--color-azul-marino)] transition duration-150">
            <option value="todas" {{ $tipoReporteSeleccionado == 'todas' ? 'selected' : '' }}>Todas</option>
            <option value="Lista MP" {{ $tipoReporteSeleccionado == 'Lista MP' ? 'selected' : '' }}>Lista MP</option>
            <option value="Lista Mixta" {{ $tipoReporteSeleccionado == 'Lista Mixta' ? 'selected' : '' }}>Lista Mixta</option>
        </select>
    </div>

    <div class="flex items-center gap-2">
        <label for="fecha_inicio" class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
            Fecha Inicio:
        </label>
        <input type="date" id="fecha_inicio" 
            class="border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-[var(--color-azul-marino)] focus:border-[var(--color-azul-marino)] transition duration-150">
    </div>

    <div class="flex items-center gap-2">
        <label for="fecha_fin" class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
            Fecha Fin:
        </label>
        <input type="date" id="fecha_fin" 
            class="border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-[var(--color-azul-marino)] focus:border-[var(--color-azul-marino)] transition duration-150">
    </div>

    <a id="btn-descargar" 
        class="inline-flex items-center justify-center gap-2 bg-[var(--color-azul-marino)] hover:bg-[var(--color-verde-cope)] text-white 
               px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg font-bold text-sm
               transition duration-300 ease-in-out hover:scale-[1.02] ml-auto">
        <i class="fas fa-download w-4 h-4"></i>
        Descargar Reporte
    </a>
</div>

    {{-- Tabla --}}
    <table id="sinResultados-table" class="w-full border border-gray-300 dark:border-gray-700 rounded-xl overflow-hidden">
        <thead class="bg-[var(--color-azul-marino)] dark:bg-[var(--color-verde-cope)] text-white">
            <tr>
                <th class="text-left px-4 py-2">Id</th>
                <th class="text-left px-4 py-2">Nombre Buscado</th>
                <th class="text-left px-4 py-2">Tipo Documento</th>
                <th class="text-left px-4 py-2">Número Documento</th>
                <th class="text-left px-4 py-2">Tipo Reporte</th>
                <th class="text-left px-4 py-2">Usuario Generador</th>
                <th class="text-left px-4 py-2">Agencia Generador</th>
                <th class="text-left px-4 py-2">Fecha de Consulta</th>
                <th class="text-left px-4 py-2 ">Verificar</th>
                <th class="text-left px-4 py-2 ">Acciones</th>  

                
              
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/scripts-micope/solicitudes-sin-procesar.js'])
@endpush
