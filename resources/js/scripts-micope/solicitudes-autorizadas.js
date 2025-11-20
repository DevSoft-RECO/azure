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

    const tabla = new DataTable('#autorizadas-table', {
        ajax: {
            url: '/solicitudes/autorizadas/data',
            data: function (d) {
                d.destinatario = destinatarioSelect?.value || null;
                d.fecha_inicio = fechaInicioInput?.value || null;
                d.fecha_fin = fechaFinInput?.value || null;
            },
            dataSrc: 'data'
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
            { data: 'updated_at' },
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
                    const tipo = destinatarioSelect.value 
                        ? ` - ${destinatarioSelect.options[destinatarioSelect.selectedIndex].text}`
                        : '';
                    return `Reporte de solicitudes autorizadas${tipo} del ${fi} al ${ff}`;
                },
                text: '📊 Exportar Excel',
                className: 'hidden',
                exportOptions: { columns: ':visible:not(:last-child)' }
            }
        ]
    });

    // 🔹 Filtros automáticos (destinatario + rango de fechas)
    [destinatarioSelect, fechaInicioInput, fechaFinInput].forEach(el => {
        if (el) {
            el.addEventListener('change', () => {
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
    if (btnExcel) {
        btnExcel.addEventListener('click', () => {
            tabla.ajax.reload(() => {
                setTimeout(() => tabla.button('.buttons-excel').trigger(), 400);
            }, false);
        });
    }
});

// import DataTable from 'datatables.net-dt';

// document.addEventListener('DOMContentLoaded', () => {
//     const tabla = new DataTable('#autorizadas-table', {
//         ajax: {
//             url: '/solicitudes/autorizadas/data',
//             dataSrc: 'data'
//         },
//         columns: [
//             { data: 'id' },
//             { data: 'login' },
//             { data: 'tipo_de_usuario' },
//             { data: 'nombre' },
//             { data: 'destinatario' },
//             { data: 'estado_cumplimiento' },
//             { data: 'estado_gerencia' },
//             { data: 'updated_at' },
//             { data: 'acciones' }
//         ],
//         columnDefs: [
//             { targets: [5,6,7], orderable: false, searchable: false, render: (data) => data }
//         ],
//         order: [[0, 'desc']],
//         responsive: true,
//         pageLength: 10,
//         language: { url: '/js/es-ES.json' }
//     });
// });
