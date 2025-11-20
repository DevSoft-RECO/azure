@extends('layouts.layout')

@section('content')
<div class="p-6 bg-white dark:bg-[#0f172a] text-gray-800 dark:text-gray-100 rounded-2xl shadow-md">

        <div class="flex items-center justify-between">

<h1 class="text-3xl font-extrabold mb-6 
           text-amber-700 dark:text-amber-400 
           flex items-center gap-3">

    <span class="px-3 py-1 bg-amber-100 dark:bg-amber-900 
                 text-amber-700 dark:text-amber-300 
                 rounded-lg border border-amber-300 dark:border-amber-600 shadow-sm">
        Autorizaciones Pendientes
    </span>

    <span class="animate-pulse w-3 h-3 rounded-full 
                 bg-red-600 dark:bg-red-400"></span>
</h1>



            <div class="flex flex-col sm:flex-row sm:items-center gap-2">

                <p class="text-xs font-medium text-[var(--color-azul-marino)] dark:text-[var(--color-verde-cope)] uppercase tracking-wider leading-none">Módulos:</p>
                    <span class="text-md font-bold text-[var(--color-azul-marino)] dark:text-white leading-none">Area de Solicitudes Rechazadas</span>
                @can('Ver-botones-navegacion-tabla-solicitudes')
                <a href="{{ route('solicitudes.autorizadas') }}" 
                class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Autorizadas
                </a>

                <a href="{{ route('solicitudes.rechazadas') }}" 
                class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Rechazadas
                </a>
                @endcan
            </div>
        </div>

    @if(session('success'))
        <div class="p-3 mb-4 text-sm text-green-700 bg-green-100 dark:bg-green-900 dark:text-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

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

        <table id="solicitudes-table" class="min-w-full border border-gray-300 dark:border-gray-700 rounded-lg">
            <thead class="bg-[#013d7b] dark:bg-[#5aba03] text-white">
                <tr>
                    <th class="px-4 py-2 text-left">ID</th>
                    <th class="px-4 py-2 text-left">Usuario</th>
                    <th class="px-4 py-2 text-left">Tipo de usuario</th>
                    <th class="px-4 py-2 text-left">Agencia Remitente</th>
                    <th class="px-4 py-2 text-left">Destinatario</th>
                    <th class="px-4 py-2 text-left">Estado Cumplimiento</th>
                    <th class="px-4 py-2 text-left">Estado Gerencia</th>
                    <th class="px-4 py-2 text-left">Fecha Recibido</th>
                    <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/scripts-micope/solicitudes-entrantes.js'])
@endpush