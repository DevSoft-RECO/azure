import DataTable from 'datatables.net-dt';
import 'datatables.net-buttons-dt';
import jszip from 'jszip';
import 'datatables.net-buttons/js/buttons.html5.js';

window.JSZip = jszip;

document.addEventListener('DOMContentLoaded', () => {
    const destinatarioSelect = document.getElementById('destinatario');
    const fechaInicioInput = document.getElementById('fecha_inicio');
    const fechaFinInput = document.getElementById('fecha_fin');
    const btnExcel = document.getElementById('btn-descargar');

    const tabla = new DataTable('#solicitudes-table', {
        ajax: {
            url: '/solicitudes/data', // Controlador Laravel
            data: function (d) {
                d.destinatario = destinatarioSelect?.value || null;
                d.fecha_inicio = fechaInicioInput?.value || null;
                d.fecha_fin = fechaFinInput?.value || null;
            }
        },
        columns: [
            { data: 'id' },
            { data: 'login' },
            { data: 'tipo_de_usuario' },
            { data: 'nombre' },
            { data: 'destinatario' },
            { data: 'estado_cumplimiento' },
            { data: 'estado_gerencia' },
            { data: 'created_at' },
            { data: 'acciones' }
        ],
        columnDefs: [
            { targets: -1, orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        responsive: true,
        pageLength: 10,
        // language: { url: '/js/es-ES.json' },
        language: { url: '/js/es-ES.json',
        searchPlaceholder: "Buscar persona por Nombre Completo",
        //  search: "",
         },
        buttons: [
            {
                extend: 'excelHtml5',
                title: function() {
                    const fi = fechaInicioInput.value || 'inicio';
                    const ff = fechaFinInput.value || 'fin';
                    return `Reporte de solicitudes del ${fi} al ${ff}`;
                },
                text: '📊 Exportar Excel',
                className: 'hidden',
                exportOptions: { columns: ':visible:not(:last-child)' } // omite "Acciones"
            }
        ]
    });

    // 🔹 Filtros automáticos
    [destinatarioSelect, fechaInicioInput, fechaFinInput].forEach(el => {
        if (el) {
            el.addEventListener('change', () => {
                // Solo aplica filtro si ambas fechas están completas o si cambió destinatario
                if (
                    el === destinatarioSelect ||
                    (fechaInicioInput.value && fechaFinInput.value)
                ) {
                    tabla.ajax.reload();
                }
            });
        }
    });

    // 🔹 Descargar Excel con filtros activos
    btnExcel.addEventListener('click', () => {
        tabla.ajax.reload(() => {
            setTimeout(() => tabla.button('.buttons-excel').trigger(), 500);
        }, false);
    });
});


// import DataTable from 'datatables.net-dt';


// document.addEventListener('DOMContentLoaded', () => {

//     const tipoReporteSelect = document.getElementById('tipo_reporte');

//     const tabla = new DataTable('#solicitudes-table', {
//         ajax: {
//             url: '/solicitudes/data', //Aca la nueva funcion para obtener los datos en json
//             data: function(d) {
//                 d.tipo_reporte = tipoReporteSelect ? tipoReporteSelect.value : null;
//             }
//         },
//         columns: [
//             { data: 'id' },
//             { data: 'login' },
//             { data: 'tipo_de_usuario' },
//             { data: 'nombre' },
//             { data: 'destinatario' },
//             { data: 'estado_cumplimiento' },
//             { data: 'estado_gerencia' },
//             { data: 'created_at' },
//             { data: 'acciones' }
//         ],
//                 columnDefs: [
//             { targets: 7, orderable: false, searchable: false, render: (data) => data }
//         ],
//          order: [[0, 'asc']],
//         responsive: true,
//         pageLength: 10,
//         language: { url: '/js/es-ES.json' },

//     });

            

//     // 🔹 Recargar tabla al cambiar filtro
//     tipoReporteSelect.addEventListener('change', () => {
//         tabla.ajax.reload();
//     });


// });
