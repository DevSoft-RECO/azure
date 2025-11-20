@extends('layouts.layout')

@section('content')
<div class="min-h-screen bg-gray-100 dark:bg-gray-900 px-6 py-8 transition-colors duration-300">
    <div class="max-w-7xl mx-auto">


        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-extrabold mb-6 
                    text-red-700 dark:text-red-400 
                    flex items-center gap-3">

                <span class="px-3 py-1 bg-red-100 dark:bg-red-900 
                            text-red-700 dark:text-red-300 
                            rounded-lg border border-red-300 dark:border-red-700 shadow-sm">
                    Solicitudes Rechazadas
                </span>

                <span class="w-3 h-3 rounded-full 
                            bg-red-600 dark:bg-red-400"></span>
            </h1>


                <div class="flex flex-col sm:flex-row sm:items-center gap-2">

                    <p class="text-xs font-medium text-[var(--color-azul-marino)] dark:text-[var(--color-verde-cope)] uppercase tracking-wider leading-none">Módulos:</p>
                    <span class="text-md font-bold text-[var(--color-azul-marino)] dark:text-white leading-none">Area de Solicitudes Rechazadas</span>
                    @can('Ver-botones-navegacion-tabla-solicitudes')
                    {{-- <a href="{{ route('solicitudes.index') }}" 
                    class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                        <i data-lucide="plus" class="w-4 h-4"></i> Solicitudes sin Procesar
                    </a>    --}}
                    <a href="{{ route('solicitudes.autorizadas') }}" 
                    class="inline-flex items-center gap-1.5 bg-azul-marino hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                        <i data-lucide="plus" class="w-4 h-4"></i> Autorizadas
                    </a>
                    @endcan

                </div>
        </div>


            <div class="overflow-x-auto">

                <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl shadow-lg mb-6 border border-gray-200 dark:border-gray-700 flex flex-wrap items-center gap-4">
                    
                    <div class="flex items-center gap-2">
                        <label for="destinatario" class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
                            Destinatario:
                        </label>
                        <select id="destinatario"
                            class="border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 focus:ring-2 focus:ring-[var(--color-azul-marino)] focus:border-[var(--color-azul-marino)] transition duration-150">
                            <option value="">Todos los destinatarios</option>
                            <option value="cumplimiento">Cumplimiento</option>
                            <option value="gerencia">Jefe de Agencia</option>
                            <option value="ambos">Ambos</option>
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

                    <button id="btn-descargar" 
                        class="inline-flex items-center justify-center gap-2 bg-[var(--color-azul-marino)] hover:bg-green-700 text-white 
                            px-5 py-2.5 rounded-lg shadow-md hover:shadow-lg font-bold text-sm
                            transition duration-300 ease-in-out hover:scale-[1.02] ml-auto">
                        <i class="fas fa-file-excel w-4 h-4"></i>
                        Exportar Excel
                    </button>
                </div>
                    
                <table id="rechazadas-table" class="min-w-full text-sm text-gray-700 dark:text-gray-200">
                    <thead class="bg-[var(--color-azul-marino)] text-white text-left uppercase text-xs tracking-wider">
                        <tr>
                            <th class="py-3 px-4">ID Solicitud</th>
                            <th class="py-3 px-4">Usuario</th>
                            <th class="py-3 px-4">Tipo Usuario</th>
                            <th class="py-3 px-4">Agencia Generadora</th>
                            <th class="py-3 px-4">Destinatario</th>
                            <th class="py-3 px-4">Estado Cumplimiento</th>
                            <th class="py-3 px-4">Estado Gerencia</th>
                            <th class="py-3 px-4">Fecha Ingreso</th>
                            <th class="py-3 px-4">Fecha Rechazo</th>
                            <th class="py-3 px-4">Acciones</th>
                            
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>


    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/scripts-micope/solicitudes-rechazadas.js'])
@endpush