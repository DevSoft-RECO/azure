@extends('layouts.layout')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- ✅ Mensajes -->
    @if(session('success'))
        <x-alert type="success" title="Éxito" :message="session('success')" />
    @endif

    <!-- ✅ Encabezado -->
    <div class="bg-blue-900 text-white rounded-2xl shadow-md p-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Reporte lista MP/Créditos</h2>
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

            <!-- Selector de Tipo de Reporte -->
            <select id="tipo-reporte" class="px-4 py-2.5 rounded-lg border border-gray-300 bg-white text-gray-700">
                <option value="mp">Solo Lista MP</option>
                <option value="mp_credito">Lista MP + Créditos</option>
            </select>

            <!-- Botón Validar / Generar Reporte -->
            <button id="btn-validar-generar"
                class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Validar / Generar Reporte
            </button>
        </div>
    </div>

    <!-- ✅ Tabla DataTables -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 overflow-x-auto">
        <table id="listamp-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>CUI</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- ✅ Modal Validar CUI/DPI -->
<div id="modal-validar-cui" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-96">
        <h3 class="text-lg font-bold mb-4 text-center text-gray-900 dark:text-white" id="modal-titulo">Validar CUI antes de generar reporte</h3>
        <input type="text" id="input-cui" placeholder="Ingrese CUI (opcional)" 
            class="w-full border border-gray-300 dark:border-gray-600 px-3 py-2 rounded mb-2 text-gray-900 dark:text-white bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div id="mensaje-validacion" class="text-center text-red-600 mb-2 hidden"></div>
        <div class="flex justify-end gap-2">
            <button id="btn-cancelar" class="px-4 py-2 bg-gray-400 rounded hover:bg-gray-500 text-white">Cancelar</button>
            <button id="btn-confirmar-cui" class="px-4 py-2 bg-green-600 rounded hover:bg-green-700 text-white">Validar</button>
        </div>
    </div>
</div>

<!-- ✅ DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    let registrosValidados = [];
    let nombreBuscadoValido = '';

    // ⚙️ Inicializar DataTable
    const tabla = $('#listamp-table').DataTable({ 
        processing: true,
        serverSide: true,
        ajax: '{{ route("listamp.data") }}',
        columns: [
            { data: 'iddatos', name: 'iddatos' },
            { data: 'nombre', name: 'nombre' },
            { data: 'cui', name: 'cui' },
        ],
        order: [[0,'asc']],
        responsive: true,
        language: { url: '/js/es-MX.json' },
    });

    // 🟩 Cambiar placeholder según tipo de reporte
    $('#tipo-reporte').on('change', function(){
        const tipo = $(this).val();
        if(tipo === 'mp_credito') {
            $('#input-cui').attr('placeholder', 'Ingrese DPI (opcional)');
            $('#modal-titulo').text('Validar DPI antes de generar reporte');
        } else {
            $('#input-cui').attr('placeholder', 'Ingrese CUI (opcional)');
            $('#modal-titulo').text('Validar CUI antes de generar reporte');
        }
    });

    // 🟩 Abrir modal para validar/generar reporte
    $('#btn-validar-generar').on('click', function(){
        const nombreBuscado = $('#listamp-table_filter input').val().trim();
        const tipoReporte = $('#tipo-reporte').val();
        
        if(nombreBuscado === ''){
            alert('Primero debe ingresar un nombre o dato para buscar.');
            return;
        }

        const dataVisible = tabla.rows({ search: 'applied' }).data().toArray();
        $('#modal-validar-cui').data('registros', dataVisible);
        $('#modal-validar-cui').data('nombreBuscado', nombreBuscado);
        $('#modal-validar-cui').data('tipoReporte', tipoReporte);
        $('#modal-validar-cui').removeClass('hidden');
    });

    // ❌ Cancelar modal
    $('#btn-cancelar').on('click', function(){
        $('#modal-validar-cui').addClass('hidden');
        $('#input-cui').val('');
    });

// ✅ Confirmar CUI/DPI y generar reporte PDF
$('#btn-confirmar-cui').on('click', function(){
    let identificacion = $('#input-cui').val().trim().replace(/\s+/g, '');
    const dataVisible = $('#modal-validar-cui').data('registros') || [];
    const nombreBuscado = $('#modal-validar-cui').data('nombreBuscado');
    const tipoReporte = $('#modal-validar-cui').data('tipoReporte');

    registrosValidados = dataVisible;
    nombreBuscadoValido = nombreBuscado;

    $('#modal-validar-cui').addClass('hidden');
    $('#input-cui').val('');

    // Determinar la ruta y parámetros según el tipo de reporte
    let url, data;
    
    if (tipoReporte === 'mp_credito') {
        // ✅ CORREGIDO: usar el nombre exacto de la ruta
        url = '{{ route("reportes.generarPDFCredito") }}'; // Sin "s" en Credito
        data = {
            _token: '{{ csrf_token() }}',
            nombre_buscado: nombreBuscadoValido,
            registros: JSON.stringify(registrosValidados),
            dpi: identificacion,
            tipo_identificacion: 'DPI'
        };
    } else {
        // ✅ Para MP también verifica el nombre exacto
        url = '{{ route("reportes.generarPDF") }}';
        data = {
            _token: '{{ csrf_token() }}',
            nombre_buscado: nombreBuscadoValido,
            registros: JSON.stringify(registrosValidados),
            cui: identificacion,
            tipo_identificacion: 'CUI'
        };
    }

    console.log('URL a llamar:', url); // Verifica en consola
    console.log('Tipo de reporte:', tipoReporte);
    console.log('Datos a enviar:', data);

    $.ajax({
        url: url,
        type: 'POST',
        xhrFields: { responseType: 'blob' },
        data: data,
        success: function(blob){
            console.log('PDF generado exitosamente');
            const url = window.URL.createObjectURL(blob);
            window.open(url, '_blank');
            registrosValidados = [];
            nombreBuscadoValido = '';
        },
        error: function(xhr, status, error){ 
            console.error('Error completo:', xhr);
            console.error('Status:', status);
            console.error('Error:', error);
            console.error('Response Text:', xhr.responseText);
            
            if (xhr.status === 405) {
                alert('Error 405: Método no permitido. Verifica que la ruta sea POST.');
            } else if (xhr.status === 404) {
                alert('Error 404: Ruta no encontrada. La ruta no existe.');
            } else {
                alert('Error al generar el reporte: ' + error);
            }
        }
    });
});

    // ⏳ Autoocultar alertas
    setTimeout(() => { $('#alert-success').fadeOut('slow'); }, 4000);
});
</script>
@endsection