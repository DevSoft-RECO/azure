@extends('layouts.layout')

@section('content')
{{-- CDN de Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous" />

<div class="container mx-auto px-6 py-2 w-full">
    {{-- HEADER DEL MÓDULO --}} 
    <div class="bg-white dark:bg-gray-800 p-4 md:p-4 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 mb-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1B365D] dark:text-gray-100 flex items-center">
                <i class="fas fa-chart-line mr-2 text-[#2E8B57] text-xl md:text-2xl"></i> 
                Reporte Consolidado de Riesgo
            </h1>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider leading-none">Módulos:</p>
                <span class="text-md font-bold text-[#1B365D] dark:text-gray-100 leading-none">MP + Crédito</span>
                <a href="{{ route('panel_principal') }}" 
                class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Panel Principal
                </a>
            </div>
        </div>
    </div>

    {{-- CONTENEDOR PRINCIPAL EN DOS COLUMNAS --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
        {{-- COLUMNA IZQUIERDA: INDICADOR VERTICAL DE PASOS --}}
        <div class="col-span-1 bg-gray-50 dark:bg-gray-900 border border-verde-cope dark:border-verde-cope rounded-xl shadow-md p-4 sticky top-0 self-start">
            <h2 class="text-lg font-semibold text-[#013d7b] dark:text-gray-100 mb-4 text-center">Progreso del Reporte</h2>
            <div id="step-indicator" class="flex flex-col items-center space-y-4">
                @php $steps = [1 => 'Buscar Persona', 2 => 'Lista MP', 3 => 'Lista Créditos', 4 => 'Generar PDF']; @endphp
                @foreach ($steps as $i => $name)
                <div class="flex flex-col items-center w-full">
                    <div class="flex flex-col items-center">
                        <div id="step-{{ $i }}-icon" 
                             class="w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-md transition duration-300 
                                 {{ $i == 1 ? 'step-active' : 'step-pending' }}" 
                             data-step="{{ $i }}">
                            {{ $i }}
                        </div>
                        <span class="text-sm mt-1 text-center transition-colors duration-300 
                             {{ $i == 1 ? 'text-azul-marino font-medium dark:text-gray-200' : 'text-verde-cope dark:text-gray-400' }}"
                             id="step-{{ $i }}-text">
                            {{ $name }}
                        </span>
                    </div>
                </div>
                @if($i < count($steps))
                <div id="line-{{ $i }}-{{ $i+1 }}" class="w-1 h-8 bg-azul-marino dark:bg-gray-600 rounded-full transition-colors duration-300"></div>
                @endif
                @endforeach
            </div>
        </div>

        {{-- COLUMNA DERECHA: CONTENIDO DE CADA PASO --}}
        <div class="col-span-4 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-verde-cope dark:border-gray-700">

            {{-- Contenido Paso 1 (Sección de Búsqueda) --}}
            <div id="content-step-1" class="mb-6">
                <h3 class="text-xl font-bold mb-4 text-[#1B365D] dark:text-gray-100 uppercase tracking-wider">1. Buscar Persona</h3>
                <label for="input-search-consolidado" class="font-semibold block mb-2 text-gray-700 dark:text-gray-300">
                    Ingrese el nombre completo o número de documento (CUI/DPI):
                </label>
                <div class="flex flex-col md:flex-row space-y-3 md:space-y-0 md:space-x-4">
                    <input type="text" id="input-search-consolidado" 
                        placeholder="Ej: Juan Pérez o 1234567890101" 
                        class="flex-grow p-3 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-[#1B365D] focus:border-[#1B365D] transition duration-150 dark:bg-gray-700 dark:text-gray-200" required />
                    <button id="btn-iniciar-busqueda" 
                        class="bg-azul-marino hover:bg-verde-cope text-white font-bold py-3 px-6 rounded-lg shadow-md transition duration-200 disabled:bg-gray-400 disabled:shadow-none">
                        <i class="fas fa-search mr-2"></i> Iniciar Búsqueda
                    </button>
                </div>
                <p id="search-feedback" class="text-sm mt-2 text-red-600 dark:text-red-400 font-medium hidden">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Ingrese al menos 3 caracteres válidos.
                </p>
            </div>

            {{-- Contenido Pasos 2, 3 y 4 (Inicialmente Oculto) --}}
            <div id="validation-steps" class="hidden mt-6">
                <div class="flex border-b border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 rounded-t-lg shadow-sm">
                    <button data-tab="mp" id="tab-mp" class="tab-button p-4 text-center font-bold text-gray-500 dark:text-gray-300 border-b-2 border-transparent flex-1 active-tab">
                        <i class="fas fa-exclamation-triangle mr-1"></i> 2. Lista MP
                    </button>
                    <button data-tab="creditos" id="tab-creditos" class="tab-button p-4 text-center font-bold text-gray-500 dark:text-gray-300 border-b-2 border-transparent flex-1">
                        <i class="fas fa-money-check-alt mr-1"></i> 3. Lista Créditos
                    </button>
                    <button data-tab="final" id="tab-final" class="tab-button p-4 text-center font-bold text-gray-500 dark:text-gray-300 border-b-2 border-transparent flex-1">
                        <i class="fas fa-file-pdf mr-1"></i> 4. Generar PDF
                    </button>
                </div>

                <div class="tab-content-container p-6 bg-white dark:bg-gray-800 border border-t-0 border-gray-300 dark:border-gray-700 rounded-b-lg shadow-inner dark:shadow-none dark:text-gray-200">
                    
                    {{-- Paso 2 --}}
                    <div id="content-mp" class="tab-content" style="display: block;">
                        <h3 class="text-2xl font-semibold mb-4 text-[#1B365D] dark:text-gray-100">Coincidencias en Lista MP</h3>
                        <div id="results-mp" class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg shadow-inner">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="table-mp"></table>
                        </div>
                        <div class="flex justify-end mt-6">
                            <button id="btn-to-creditos" class="bg-[#1B365D] hover:bg-verde-cope text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
                                Siguiente: Créditos <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Paso 3 --}}
                    <div id="content-creditos" class="tab-content hidden">
                        <h3 class="text-2xl font-semibold mb-4 text-[#1B365D] dark:text-gray-100">Coincidencias en Lista de Créditos</h3>
                        <div id="results-creditos" class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg shadow-inner">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="table-creditos"></table>
                        </div>
                        <div class="flex justify-between mt-6">
                            <button id="btn-back-mp" class="bg-gray-300 hover:bg-gray-400 text-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500 dark:text-gray-100 font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
                                <i class="fas fa-arrow-left mr-2"></i> Volver a MP
                            </button>
                            <button id="btn-to-final" class="bg-[#1B365D] hover:bg-verde-cope text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
                                Ir a Verificar <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Paso 4 --}}
                    <div id="content-final" class="tab-content hidden">
                        <h3 class="text-2xl font-semibold mb-4 text-[#1B365D] dark:text-gray-100">Validación Final y Generación</h3>
                        <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-lg border border-gray-200 dark:border-gray-700 mb-6">
                            <p class="text-md font-medium mb-4 text-[#2E8B57] dark:text-green-400">
                                <i class="fas fa-lock mr-2"></i> Ingrese el <strong>CUI/DPI</strong> para confirmar la identidad antes de generar el reporte.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- <div>
                                    <label for="select-tipo-documento" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo de Documento:</label>
                                    <select id="select-tipo-documento" class="p-3 border border-gray-300 dark:border-gray-600 rounded-lg w-full bg-white dark:bg-gray-700 dark:text-gray-200 focus:ring-[#1B365D] focus:border-[#1B365D]" disabled>
                                        <option value="CUI" selected>CUI/DPI</option>
                                    </select>
                                </div> --}}
                                <div>
                                    <label class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Tipo de Documento:</label>
                                    <div class="p-3 border border-gray-300 dark:border-gray-600 rounded-lg w-full bg-white dark:bg-gray-700 dark:text-gray-200 shadow-sm flex items-center h-[52px]">
                                        <span class="font-semibold">CUI/DPI</span>
                                    </div>
                                </div>
                                <div>
                                    <label for="input-documento" class="block font-medium text-gray-700 dark:text-gray-300 mb-1">Documento a Validar:</label>
                                    <input type="text" id="input-documento" 
                                        placeholder="Ingrese CUI/DPI del sujeto" 
                                        class="p-3 border border-gray-300 dark:border-gray-600 rounded-lg w-full focus:ring-[#1B365D] focus:border-[#1B365D] dark:bg-gray-700 dark:text-gray-200" />
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <button id="btn-nueva-busqueda" 
                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-lg shadow-xl transition duration-200 text-lg">
                                <i class="fas fa-redo-alt mr-2"></i> Nueva Búsqueda
                            </button>

                            <button id="btn-generar-pdf" 
                                class="bg-azul-marino hover:bg-red-500 text-white font-bold py-3 px-8 rounded-lg shadow-xl transition duration-200 disabled:bg-gray-400 disabled:shadow-none text-lg">
                                <i class="fas fa-file-pdf mr-2"></i> Verificar/Generar Solicitud
                            </button>
                        </div>
                        <p id="pdf-loading-feedback" class="mt-4 text-md text-[#1B365D] dark:text-gray-200 font-semibold hidden flex items-center">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Generando Solicitud, por favor espere...
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 🔹 MODAL DE AUTORIZACIÓN ACTUALIZADO --}}
<div id="modal-autorizacion" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="bg-gradient-to-r from-azul-marino to-verde-cope text-white p-6 rounded-t-xl">
            <h2 class="text-2xl font-bold flex items-center">
                <i class="fas fa-shield-alt mr-3"></i>
                Autorización Requerida
            </h2>
            <p class="text-blue-100 mt-2">
                Se detectaron coincidencias que requieren revisión. Ingrese las justificaciones obligatorias para generar la solicitud.
            </p>

                                                              {{-- Información importante --}}
                <div class="bg-yellow-50 dark:bg-yellow-900/50 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-6">
                    <h4 class="font-semibold text-yellow-800 dark:text-yellow-300 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Importante
                    </h4>
                    <p class="text-sm text-yellow-700 dark:text-yellow-400">
                        Presionar el boton de cancelar si no va a realizar ninguna ninguna excepción.
                    </p>
                </div>
        </div>


        <div class="p-6">
            {{-- Información de la consulta --}}
            <div class="bg-blue-50 dark:bg-blue-900/50 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">

                <h3 class="font-semibold text-blue-800 dark:text-blue-300 mb-2 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Información de la Consulta
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-900 dark:text-gray-200">
                    <div>
                        <span class="font-medium text-gray-700 dark:text-gray-300">Nombre Consultado:</span>
                        <span id="modal-nombre-consultado" class="ml-2">-</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700 dark:text-gray-300">Documento Ingresado:</span>
                        <span id="modal-documento" class="ml-2">-</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="font-medium text-gray-700 dark:text-gray-300">Autorización requerida de:</span>
                        <span id="modal-destinatario" class="ml-2 text-blue-600 dark:text-blue-400 font-semibold">-</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="font-medium text-gray-700 dark:text-gray-300">Estado:</span>
                        <span class="ml-2 text-red-600 dark:text-red-400 font-semibold">REQUIERE AUTORIZACIÓN</span>
                    </div>
                </div>
            </div>

            {{-- Formulario de autorización --}}
            <form id="form-autorizacion">
                {{-- Checkbox Forzar Excepción --}}
                <div class="mb-6">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" id="forzar_excepcion" name="forzar_excepcion" 
                            class="w-5 h-5 text-verde-cope focus:ring-verde-cope border-gray-300 dark:border-gray-600 rounded dark:bg-gray-700" required>
                        <span class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                            Forzar Excepción *
                        </span>
                    </label>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 ml-8">
                        <span class="font-medium text-red-600 dark:text-red-400">OBLIGATORIO:</span> Debe marcar esta opción y agregar las Justificaciones correspondientes.
                    </p>
                </div>

                {{-- Campos de Observación (Inicialmente Ocultos) --}}
                <div class="space-y-4">
                    {{-- Observación Cumplimiento --}}
                    <div id="campo-observacion-cumplimiento" class="campo-observacion hidden">
                        <label for="observacion_cumplimiento" class="block font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-edit mr-2 text-azul-marino"></i>
                            Justificación para Área de Cumplimiento *
                        </label>
                        <textarea id="observacion_cumplimiento" name="observacion_cumplimiento" 
                                rows="3" 
                                placeholder="Ingrese las observaciones obligatorias para el área de cumplimiento..."
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-azul-marino focus:border-azul-marino resize-none dark:bg-gray-700 dark:text-gray-200"
                                required></textarea>
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">Campo obligatorio para este destinatario</p>
                    </div>

                    {{-- Observación Gerencia --}}
                    <div id="campo-observacion-gerencia" class="campo-observacion hidden">
                        <label for="observacion_gerencia" class="block font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-edit mr-2 text-verde-cope"></i>
                            Justificación para Jefe de Agencia *
                        </label>
                        <textarea id="observacion_gerencia" name="observacion_gerencia" 
                                rows="3" 
                                placeholder="Ingrese las observaciones obligatorias para el jefe de agencia..."
                                class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-verde-cope focus:border-verde-cope resize-none dark:bg-gray-700 dark:text-gray-200"
                                required></textarea>
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">Campo obligatorio para este destinatario</p>
                    </div>
                </div>

                {{-- Información importante --}}
                <div class="bg-yellow-50 dark:bg-yellow-900/50 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-6">
                    <h4 class="font-semibold text-yellow-800 dark:text-yellow-300 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Importante
                    </h4>
                    <p class="text-sm text-yellow-700 dark:text-yellow-400">
                        Al enviar esta solicitud, se generará un PDF que incluirá sus justificaciones y se enviará automáticamente a los destinatarios correspondientes para su autorización.
                    </p>
                </div>

                {{-- Botones de acción --}}
                <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" id="btn-cancelar-autorizacion" 
                            class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 font-semibold rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <i class="fas fa-times mr-2"></i> Cancelar
                    </button>
                    <button type="button" id="btn-enviar-autorizacion" 
                            class="px-6 py-3 bg-azul-marino text-white font-semibold rounded-lg hover:bg-verde-cope transition duration-200">
                        <i class="fas fa-file-pdf mr-2"></i> Generar Solicitud y Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- 🔹 RUTAS ACTUALIZADAS --}}
<script>
    window.BUSCAR_MP_URL = "{{ route('mpCredito.searchMP') }}"; 
    window.BUSCAR_CREDITOS_URL = "{{ route('mpCredito.searchCreditos') }}"; 
    window.GENERAR_PDF_DECISION_URL = "{{ route('mpCredito.generarPDFDecision') }}"; 
 
</script>

{{-- Scripts --}}
@push('scripts')
    @vite(['resources/js/scripts-micope/mpcredito.js'])
@endpush

{{-- Estilos CSS adicionales actualizados para Dark Mode --}}
@push('styles')
<style>
    /* Estilos base (Light Mode) */
    .step-active {
        background-color: #1B365D;
        color: white;
        border: 2px solid #1B365D;
    }
    .step-completed {
        background-color: #2E8B57;
        color: white;
        border: 2px solid #2E8B57;
    }
    .step-pending {
        background-color: #E5E7EB;
        color: #6B7280;
        border: 2px solid #D1D5DB;
    }
    .step-line-active {
        background-color: #2E8B57 !important;
    }
    .active-tab {
        color: #1B365D;
        border-bottom-color: #1B365D !important;
    }
    .tab-button {
        transition: all 0.3s ease;
    }
    .tab-button:hover {
        background-color: #F3F4F6;
    }
    /* Estilos para campos obligatorios */
    .campo-obligatorio::after {
        content: " *";
        color: #EF4444;
    }

    /* Estilos Dark Mode */
    /* El selector dark: es manejado por Tailwind, pero para los estilos fijos en <style> debemos usar la media query o selectores específicos si aplica */
    @media (prefers-color-scheme: dark) {
        .dark .step-pending {
            background-color: #374151; /* gray-700 */
            color: #D1D5DB; /* gray-300 */
            border: 2px solid #4B5563; /* gray-600 */
        }
        .dark .tab-button:hover {
            background-color: #374151; /* gray-700 hover */
        }
        .dark .active-tab {
            color: #194580; /* light blue for visibility */
            border-bottom-color: #DBEAFE !important;
        }
    }
</style>
@endpush