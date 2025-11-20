import DataTable from 'datatables.net-dt';
import 'datatables.net-buttons-dt';
import jszip from 'jszip';
import 'datatables.net-buttons/js/buttons.html5.js';

window.JSZip = jszip;

document.addEventListener('DOMContentLoaded', () => {

    const tipoReporteSelect = document.getElementById('tipo_reporte');
    const fechaInicioInput = document.getElementById('fecha_inicio');
    const fechaFinInput = document.getElementById('fecha_fin');

    const tabla = new DataTable('#sinResultados-table', {
        ajax: {
            url: '/consultas/sinResultados/data',
            dataSrc: 'data',
            data: function(d) {
                d.tipo_reporte = tipoReporteSelect.value;
                d.fecha_inicio = fechaInicioInput?.value || null;
                d.fecha_fin = fechaFinInput?.value || null;
            }
        },

        columns: [
            { data: 'id' },
            { data: 'nombre_buscado' },
            { data: 'tipo_documento' },
            { data: 'numero_documento' },
            { data: 'tipo_reporte' },
            { data: 'usuario' },
            { data: 'agencia' },
            { data: 'fecha_consulta' },
            { data: 'verificacion', title: 'Verificación', orderable: false, searchable: false },
            { data: 'acciones', title: 'Acciones', orderable: false, searchable: false }
        ],

        columnDefs: [
            {
                targets: -2, // verificacion
                data: 'verificacion',
                render: function(data) {
                    return data ?? '';
                }
            },
            {
                targets: -1, // acciones
                data: 'acciones',
                render: function(data) {
                    return data ?? '';
                }
            }
        ],

        order: [[0, 'desc']],
        responsive: true,
        pageLength: 10,
        language: {
            url: '/js/es-ES.json',
            searchPlaceholder: "Buscar persona por Nombre Completo",
        },
        buttons: [
            {
                extend: 'excelHtml5',
                title: function() {
                    const fi = fechaInicioInput.value || 'inicio';
                    const ff = fechaFinInput.value || 'fin';
                    return `LISTA DE CONSULTAS SIN RESULTADOS TRAS VALIDAR del ${fi} al ${ff}`;
                },
                text: '📊 Exportar Excel',
                className: 'hidden'
            }
        ]
    });

    // Botón excel real
    const btnExcel = document.querySelector('#btn-descargar');

    // 🔹 Recarga por filtros
    [tipoReporteSelect, fechaInicioInput, fechaFinInput].forEach(el => {
        if (el) {
            el.addEventListener('change', () => {
                if (
                    el === tipoReporteSelect ||
                    (fechaInicioInput.value && fechaFinInput.value)
                ) {
                    tabla.ajax.reload();
                }
            });
        }
    });

    // 🔹 Descargar Excel
    btnExcel.addEventListener('click', () => {
        tabla.ajax.reload(() => {
            setTimeout(() => {
                tabla.button('.buttons-excel').trigger();

                Swal.fire({
                    icon: "success",
                    title: "¡Reporte descargado!",
                    text: 'El reporte se descargó correctamente.',
                    timer: 5000,
                    timerProgressBar: true
                });

                tipoReporteSelect.value = 'todas';
                fechaInicioInput.value = '';
                fechaFinInput.value = '';

                setTimeout(() => tabla.ajax.reload(), 600);
            }, 500);
        }, false);
    });

    // 🟡🔹 Acción: Verificar registro
    document.addEventListener('click', async (e) => {
        if (e.target.classList.contains('btn-verificar')) {
            const id = e.target.getAttribute('data-id');

            const confirm = await Swal.fire({
                title: '¿Verificar registro?',
                text: 'Una vez verificado no podrá modificarse.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, verificar',
                cancelButtonText: 'Cancelar'
            });

            if (confirm.isConfirmed) {
                try {
                    const response = await fetch(`/consultas/verificar/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        Swal.fire('Hecho', data.message, 'success');
                        tabla.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', data.message || 'No se pudo verificar el registro', 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'Hubo un problema al procesar la solicitud.', 'error');
                }
            }
        }
    });

    // 🔴 🗑️ Acción: Eliminar registro
    document.addEventListener('click', async (e) => {
        if (e.target.classList.contains('btn-eliminar')) {
            const id = e.target.getAttribute('data-id');

            const confirm = await Swal.fire({
                title: '¿Eliminar registro?',
                text: 'Esta acción no se puede deshacer.',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });

            if (confirm.isConfirmed) {
                try {
                    const response = await fetch(`/consultas/sinResultados/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        Swal.fire('Eliminado', data.message, 'success');
                        tabla.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', data.message || 'No se pudo eliminar el registro', 'error');
                    }
                } catch (error) {
                    Swal.fire('Error', 'Hubo un problema al procesar la solicitud.', 'error');
                }
            }
        }
    });

});
