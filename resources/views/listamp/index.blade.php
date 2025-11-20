@extends('layouts.layout')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- ✅ Mensajes -->
    @if(session('success'))
        <x-alert type="success" title="Éxito" :message="session('success')" />
    @endif

    <!-- ✅ Encabezado -->
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Lista MP</h2>
            <nav class="text-sm">
                <span class="opacity-80">Inicio</span> /
                <span class="font-semibold text-white">Lista MP</span>
            </nav>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <a id="btn-descargar" 
               class="inline-flex items-center gap-1.5 bg-orange-500 hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="plus" class="w-4 h-4"></i> 📥 Descargar Reporte
            </a>
            <a href="{{ route('listamp.create') }}" 
               class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="plus" class="w-4 h-4"></i> Nuevo Registro
            </a>
        </div>
    </div>

    


    <!-- ✅ Tabla DataTables -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 overflow-x-auto">
    <a href="{{ route('export.listasmp') }}"
    class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
    Descargar TABLA COMPLETA
    </a>
   
        <table id="listamp-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th>Acciones</th>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo Ident</th>
                    <th>Registro</th>
                    <th>CUI</th>
                    <th>Pasaporte</th>
                    <th>Lugar Origen</th>
                    <th>Fecha Respuesta</th>
                    <th>NIT</th>
                    <th>Fecha Oficio</th>
                    <th>Fiscalía</th>
                    <th>Oficio</th>
                    <th>Tipo Persona</th>
                    <th>Fecha Coope</th>
                    <th>Fecha Cumpl</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- 🪟 Modal de descarga -->
    <div id="modal-fechas" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4 relative">
            <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Seleccionar rango de fechas de los Registros</h2>

            <div class="space-y-4">
                <div>
                    <label for="fecha_inicio" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Desde:
                    </label>
                    <input type="date" id="fecha_inicio"
                        class="mt-1 w-full border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-200 rounded-lg focus:ring-green-600 focus:border-green-600">
                </div>
                <div>
                    <label for="fecha_fin" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Hasta:
                    </label>
                    <input type="date" id="fecha_fin"
                        class="mt-1 w-full border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-200 rounded-lg focus:ring-green-600 focus:border-green-600">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button id="cerrar-modal"
                    class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold">
                    Cancelar
                </button>
                <button id="btn-excel"
                    class="px-5 py-2 rounded-lg bg-verde-cope hover:bg-green-800 text-white font-semibold">
                    📊 Descargar Excel
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    @vite(['resources/js/scripts-micope/tabla-lista-mp.js'])
@endpush

