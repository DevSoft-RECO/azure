// listaCredito.js (estilo que funciona igual que tu otra tabla)
import DataTable from 'datatables.net-dt';
import 'datatables.net-buttons-dt';
import jszip from 'jszip';
import 'datatables.net-buttons/js/buttons.html5.js';

window.JSZip = jszip;

document.addEventListener('DOMContentLoaded', () => {
    const fechaInicioInput = document.getElementById('fecha_inicio');
    const fechaFinInput = document.getElementById('fecha_fin');
    const btnExcel = document.getElementById('btn-descargar');

    const tabla = new DataTable('#listaCredito-table', {
        ajax: {
            url: '/listaCredito/data',
            data: function (d) {
                // si tu backend espera fecha_inicio/fecha_fin
                d.fecha_inicio = fechaInicioInput?.value || null;
                d.fecha_fin = fechaFinInput?.value || null;
            },
            dataSrc: 'data' // importante: tu backend debe devolver { data: [...] }
        },

        // si tu backend devuelve objetos con esas claves:
        columns: [
            { data: "id" },
            { data: "id_usuario" },
            { data: "dpi" },
            { data: "nombre" },
            { data: "motivo" },
            { data: "descripcion" },
            { data: "acciones" }
        ],

        columnDefs: [
            { targets: -1, orderable: false, searchable: false }
        ],

        order: [[0, 'desc']],
        responsive: true,
        pageLength: 10,
        language: { url: '/js/es-ES.json' },

        buttons: [
            {
                extend: 'excelHtml5',
                title: function() {
                    const fi = fechaInicioInput?.value || 'inicio';
                    const ff = fechaFinInput?.value || 'fin';
                    return `Reporte de datos del ${fi} al ${ff}`;
                },
                text: '📊 Exportar Excel',
                className: 'hidden',
                exportOptions: { columns: ':visible:not(:last-child)' }
            }
        ]
    });

    // Filtros automáticos (solo rango de fechas)
    [fechaInicioInput, fechaFinInput].forEach(el => {
        if (el) {
            el.addEventListener('change', () => {
                if (fechaInicioInput.value && fechaFinInput.value) {
                    tabla.ajax.reload();
                }
            });
        }
    });

    // Descargar Excel con filtros activos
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
