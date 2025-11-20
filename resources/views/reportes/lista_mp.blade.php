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
            <h2 class="text-3xl font-bold mb-2">Reporte Lista MP</h2>
            <nav class="text-sm">
                <span class="opacity-80">Inicio</span> /
                <span class="font-semibold text-white">Reportes</span>
            </nav>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <a href="{{ route('panel_principal') }}" 
               class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="plus" class="w-4 h-4"></i> Panel Principal
            </a>

            <!-- Botón Validar / Generar Reporte -->
            <button id="btn-validar-generar"
                class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Verificar con Documento
            </button>
        </div>
    </div>

    <!-- ✅ Tabla DataTables (Se le ha añadido el ID para ocultarla) -->
    <div id="table-container" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 overflow-x-auto">
        <table id="listamp-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>CUI</th>
                    <th>Pasaporte</th>
                    <th>NIT</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- ✅ Contenedor de Pasos - INICIALMENTE OCULTO -->
    <div id="validation-steps" class="mt-6 hidden"> 

        <!-- PASO 1: Ingrese Documento (Visible por defecto cuando 'validation-steps' se muestra) -->
        <div id="step-1" class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 mb-6">
            <h3 class="text-xl font-semibold mb-4 text-blue-900 dark:text-white flex items-center gap-2">
                 <i data-lucide="hash" class="w-5 h-5"></i> 1. Ingrese el Documento a Validar
            </h3>
            <form id="form-validacion-documento">
                @csrf
                <input type="hidden" id="input-nombre-buscado" name="nombre_buscado">
                <input type="hidden" id="input-registros-visibles" name="registros">
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="select-tipo-documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo de Documento</label>
                        <select id="select-tipo-documento" name="tipo_identificacion"
                            class="w-full border border-gray-300 dark:border-gray-600 px-3 py-2 rounded text-gray-900 dark:text-white bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="CUI">CUI</option>
                            <option value="Pasaporte">Pasaporte</option>
                            <option value="Nit">NIT</option>
                            <option value="SinDocumento">Sin documento (Solo Nombre)</option>
                        </select>
                    </div>
        
                    <div class="sm:col-span-2">
                        <label for="input-documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Número de Documento</label>
                        <input type="text" id="input-documento" name="documento" placeholder="Ingrese CUI, Pasaporte o NIT" 
                            class="w-full border border-gray-300 dark:border-gray-600 px-3 py-2 rounded text-gray-900 dark:text-white bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
        
                <div id="mensaje-validacion" class="text-center text-red-600 mt-4 hidden"></div>
        
                <div class="flex justify-end mt-6">
                    <button id="btn-confirmar-cui" type="submit" 
                        class="px-6 py-2 bg-blue-600 rounded-lg hover:bg-blue-700 text-white font-semibold transition duration-200">
                        <i data-lucide="check" class="w-4 h-4 inline mr-1"></i> Confirmar Validación
                    </button>
                </div>
            </form>
        </div>


        <!-- PASO 2: Solicitud de Autorización (Inicialmente oculto) -->
<div id="step-2" class="hidden bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 mb-6">

    <!-- Resumen de Consulta: diseño más corporativo -->
    <div id="resumen-consulta" class="hidden mb-4 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 bg-gradient-to-r from-blue-50 to-white dark:from-gray-700 dark:to-gray-800">
        <h4 class="font-semibold text-blue-800 dark:text-blue-400 mb-3 flex items-center gap-2">
            <i data-lucide="info" class="w-5 h-5"></i> Resumen de la Consulta y Coincidencia Econtrada
        </h4>
        <div id="resumen-datos" class="grid grid-cols-1 md:grid-cols-2 gap-4">
 {{-- // aca el js rellena esos campos --}}
        </div>
    </div>

    <h3 class="text-xl font-semibold mb-4 text-red-700 dark:text-red-400 flex items-center gap-2">
         <i data-lucide="alert-triangle" class="w-5 h-5"></i> 2. Autorización Requerida
    </h3>
    
    <div id="coincidence-details" class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-lg mb-4">
        <p class="font-semibold text-lg" id="coincidence-message">Se detectaron coincidencias que requieren autorización.</p>
        <p class="text-sm">El PDF ha sido generado y guardado. Complete el formulario para enviar la solicitud de aprobación.</p>
        <p class="font-semibold text-lg" id="coincidence-message">Cancele el proceso si no se va a proceder.</p>
    </div>

    <form id="form-solicitud-autorizacion">
        @csrf
        <input type="hidden" id="solicitud_pdf_path" name="pdf_path">
        <input type="hidden" id="solicitud_nombre_buscado" name="nombre_consultado">
        <input type="hidden" id="solicitud_documento" name="documento">
        <input type="hidden" id="solicitud_tipo_identificacion" name="tipo_identificacion">
        <input type="hidden" id="solicitud_registros_json" name="registros">
        
        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" id="checkbox-forzar-excepcion" name="forzar_excepcion" class="form-checkbox text-blue-600 h-5 w-5 rounded">
                <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Forzar Excepción / Incluir Observación</span>
            </label>
        </div>

        <div id="observacion-container" class="mb-6 hidden">
            <label for="observacion_cumplimiento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Justificación para Cumplimiento</label>
            <textarea id="observacion_cumplimiento" name="observacion_cumplimiento" rows="4" placeholder="Ingrese las razones para solicitar la excepción."
                class="w-full border border-gray-300 dark:border-gray-600 px-3 py-2 rounded text-gray-900 dark:text-white bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>
        
        <div class="flex justify-end gap-3">
             <button id="btn-cancelar-solicitud" type="button" class="px-6 py-2 bg-gray-400 rounded-lg hover:bg-gray-500 text-white font-semibold transition duration-200">
                Cancelar
             </button>
            <button id="btn-enviar-solicitud" type="submit" 
                class="px-6 py-2 bg-red-600 rounded-lg hover:bg-red-700 text-white font-semibold transition duration-200">
                <i data-lucide="send" class="w-4 h-4 inline mr-1"></i> Enviar Solicitud de Autorización
            </button>
        </div>
    </form>
</div>

    </div>
</div>


<script>
    // URL para la generación (que devuelve PDF o JSON)
    window.GENERAR_PDF_URL = "{{ route('reportes.lista-mp.generar_pdf') }}"; 

    // URL para la petición POST del Paso 2 (registrar la solicitud en DB)
    window.REGISTRAR_SOLICITUD_URL = "{{ route('reportes.lista-mp.registrarSolicitud') }}"; 
    
    // URL para obtener datos filtrados del servidor
    window.OBTENER_FILTRADOS_URL = "{{ route('reportes.datosFiltrados') }}"; 
</script>

@endsection

@push('scripts')
    @vite(['resources/js/scripts-micope/lista-mp.js'])
@endpush
