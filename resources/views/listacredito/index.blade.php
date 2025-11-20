@extends('layouts.layout')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Mensajes -->
    @if(session('success'))
        <div id="alert-success" class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md mb-6" role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold">Éxito</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Encabezado -->
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Lista Negra de Crédito</h2>
            <nav class="text-sm">
                <span class="opacity-80">Inicio</span> /
                <span class="font-semibold text-white">Lista Negra de Crédito</span>
            </nav>
        </div>

        <a href="{{ route('listaCredito.create') }}" 
           class="mt-4 sm:mt-0 inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
            <i data-lucide="plus" class="w-4 h-4"></i> Nuevo Registro
        </a>
    </div>

    <!-- Tabla DataTables -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 overflow-x-auto">

    <a href="{{ route('export.listacredito') }}"
    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
    Descargar TABLA COMPLETA
    </a>
        <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl shadow-lg mb-6 border border-gray-200 dark:border-gray-700 flex flex-wrap items-center gap-4">
             
                <div class="flex items-center gap-2">
                    <label for="destinatario" class="text-sm font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
                        Descarga los datos de
                    </label>
               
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

        <table id="listaCredito-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th>ID</th>
                    <th>ID USUARIO</th>
                    <th>DPI</th>
                    <th>Nombre</th>
                    <th>Motivo</th>
                    <th>Descripción Motivo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

@endsection

@vite(['resources/js/scripts-micope/tabla-lista-credito.js'])
