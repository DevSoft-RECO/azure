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


    const tabla = new DataTable('#rechazadas-table', {
        ajax: {
            url: '/solicitudes/rechazadas/data',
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
            { data: 'agencia' },
            { data: 'destinatario' },
            { data: 'estado_cumplimiento' },
            { data: 'estado_gerencia' },
            { data: 'created_at' },
            { data: 'updated_at' },
            { data: 'acciones' }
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
                    return `Reporte de solicitudes rechazadas del ${fi} al ${ff}`;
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
                // Se recarga la tabla si cambió destinatario o ambas fechas están completas
                if (
                    el === destinatarioSelect ||
                    (fechaInicioInput.value && fechaFinInput.value)
                ) {
                    tabla.ajax.reload();
                }
            });
        }
    });

 

    // 🔹 Descargar Excel y restablecer filtros
    btnExcel.addEventListener('click', () => {
        tabla.ajax.reload(() => {
            setTimeout(() => {
                // 1 Genera el Excel
                tabla.button('.buttons-excel').trigger();

                // 2 Muestra alerta de éxito
                Swal.fire({
                    icon: "success",
                    title: "¡Reporte descargado!",
                    text: 'El reporte se descargó correctamente y se restablecieron los filtros.',
                    timer: 5000,  // opcional: cierra automáticamente después de 5 segundos
                    timerProgressBar: true

                    });

                // 3 Limpia los filtros
                destinatarioSelect.value = '';
                fechaInicioInput.value = '';
                fechaFinInput.value = '';

                // 4 Vuelve a mostrar todos los datos sin filtros
                setTimeout(() => {
                    tabla.ajax.reload();
                }, 600);
            }, 500);
        }, false);
    });

});
