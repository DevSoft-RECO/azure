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
            <h2 class="text-3xl font-bold mb-2">Lista MP - Crédito</h2>
            <nav class="text-sm">
                <span class="opacity-80">Inicio</span> /
                <span class="font-semibold text-white">Lista MP Crédito</span>
            </nav>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
            <!-- Validar DPI -->
            <button id="btn-validar-dpi"
                class="inline-flex items-center gap-1.5 bg-green-700 hover:bg-green-800 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                <i data-lucide="check-circle" class="w-4 h-4"></i> Validar DPI / Generar Reporte
            </button>
        </div>
    </div>

    <!-- ✅ Tabla (solo nombre y DPI/CUI) -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6 overflow-x-auto">
        <table id="listampcredito-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
            <thead class="bg-gradient-to-r from-green-800 to-teal-700 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>DPI</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- ✅ Modal Validar DPI -->
<div id="modal-validar-dpi" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-96">
        <h3 class="text-lg font-bold mb-4 text-center text-gray-900 dark:text-white">Validar DPI del Cliente</h3>
        <input type="text" id="input-dpi" placeholder="Ingrese DPI para validar" 
            class="w-full border border-gray-300 dark:border-gray-600 px-3 py-2 rounded mb-2 text-gray-900 dark:text-white bg-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <div id="mensaje-validacion-dpi" class="text-center text-red-600 mb-2 hidden"></div>
        <div class="flex justify-end gap-2">
            <button id="btn-cancelar-dpi" class="px-4 py-2 bg-gray-400 rounded hover:bg-gray-500 text-white">Cancelar</button>
            <button id="btn-confirmar-dpi" class="px-4 py-2 bg-green-600 rounded hover:bg-green-700 text-white">Validar</button>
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
    let dpiValido = '';

    // ⚙️ Inicializar DataTable (solo ID, nombre, dpi)
    const tabla = $('#listampcredito-table').DataTable({ 
        processing: true,
        serverSide: true,
        ajax: '{{ route("reportes.listaMP.data") }}',
        columns: [
            { data: 'iddatos', name: 'iddatos' },
            { data: 'nombre', name: 'nombre' },
            { data: 'dpi', name: 'dpi' },
        ],
        order: [[0,'asc']],
        responsive: true,
        language: { url: '/js/es-MX.json' },
    });

    // 🟩 Abrir modal validar DPI
    $('#btn-validar-dpi').on('click', function(){
        $('#modal-validar-dpi').removeClass('hidden');
    });

    // ❌ Cancelar
    $('#btn-cancelar-dpi').on('click', function(){
        $('#modal-validar-dpi').addClass('hidden');
        $('#input-dpi').val('');
        $('#mensaje-validacion-dpi').addClass('hidden');
    });

    // ✅ Confirmar DPI y generar reporte
    $('#btn-confirmar-dpi').on('click', function(){
        const dpiIngresado = $('#input-dpi').val().trim();
        if(dpiIngresado === ''){
            $('#mensaje-validacion-dpi').text('Debe ingresar un DPI válido').removeClass('hidden');
            return;
        }

        $.ajax({
            url: '{{ route("listampcredito.validar") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                dpi: dpiIngresado
            },
            success: function(response){
                if(response.existe){
                    dpiValido = dpiIngresado;
                    registrosValidados = [response.dato];

                    $('#modal-validar-dpi').addClass('hidden');
                    $('#input-dpi').val('');

                    // 🔹 Generar reporte PDF
                    $.ajax({
                        url: '{{ route("listampcredito.reporte") }}',
                        type: 'POST',
                        xhrFields: { responseType: 'blob' },
                        data: {
                            _token: '{{ csrf_token() }}',
                            registros: JSON.stringify(registrosValidados),
                            dpi: dpiValido
                        },
                        success: function(blob){
                            const url = window.URL.createObjectURL(blob);
                            window.open(url, '_blank');
                        },
                        error: function(){
                            alert('Error al generar el reporte.');
                        }
                    });
                } else {
                    $('#mensaje-validacion-dpi').text('❌ No se encontró el DPI en la base de datos.').removeClass('hidden');
                }
            },
            error: function(){
                alert('Error al validar el DPI.');
            }
        });
    });

    // ⏳ Ocultar alertas
    setTimeout(() => { $('#alert-success').fadeOut('slow'); }, 4000);
});
</script>
@endsection
