import DataTable from 'datatables.net-dt';
import 'datatables.net-buttons-dt';
import jszip from 'jszip';
import 'datatables.net-buttons/js/buttons.html5.js';

window.JSZip = jszip;

document.addEventListener('DOMContentLoaded', () => {
    // Inicializa DataTable
    const tabla = new DataTable('#listamp-table', {

        // --- 🔑 PARÁMETROS CLAVE PARA LA OPTIMIZACIÓN ---
        processing: true, // Muestra el indicador de 'Cargando...'
        serverSide: true, // 🔥 ¡ESTO ACTIVA LA PAGINACIÓN Y FILTRADO BAJO DEMANDA!
        // -------------------------------------------------
        ajax: {
            url: '/listasmp/data',
            data: function (d) {
                d.fecha_inicio = document.querySelector('#fecha_inicio')?.value;
                d.fecha_fin = document.querySelector('#fecha_fin')?.value;
            }
        },
        columns: [
            { data: 'acciones', orderable: false, searchable: false },
            { data: 'iddatos'}, // 👈 Ocultar columna ID en la vista
            { data: 'nombre' },
            { data: 'tipo_identificacion' },
            { data: 'registro' },
            { data: 'cui' },
            { data: 'pasaporte' },
            { data: 'lugar_origen' },
            { data: 'fecha_respuesta' },
            { data: 'nit' },
            { data: 'fecha_of' },
            { data: 'fiscalia' },
            { data: 'oficio' },
            { data: 'tipo_p' },
            { data: 'fecha_cooperativa' },
            { data: 'fecha_cumplimiento' }
            
        ],
        order: [[1, 'asc']],
        responsive: true,
        pageLength: 10,
        // language: { url: '/js/es-ES.json' },
        language: { url: '/js/es-ES.json',
        searchPlaceholder: "Buscar Persona",
        //  search: "",
         },
        buttons: [
            {
                extend: 'excelHtml5',
                title: function() {
                        const fechaInicio = document.querySelector('#fecha_inicio').value;
                        const fechaFin = document.querySelector('#fecha_fin').value;
                        return `REGISTROS INGRESADOS DEL ${fechaInicio} AL ${fechaFin}`;
                    },
                text: '📊 Exportar Excel',
                className: 'hidden',
                exportOptions: {
                    columns: ':not(:first-child)' // 👈 Excluir columna 0 (acciones) y 1 (ID)
                }
            }
        ]
    });

    const modal = document.querySelector('#modal-fechas');
    const btnAbrir = document.querySelector('#btn-descargar');
    const btnCerrar = document.querySelector('#cerrar-modal');
    const btnExcel = document.querySelector('#btn-excel');

    // 🟢 Abrir modal
    btnAbrir.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    // 🔴 Cerrar modal
    btnCerrar.addEventListener('click', () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });

    // 📊 Descargar Excel con las fechas seleccionadas
    btnExcel.addEventListener('click', () => {
        const fechaInicio = document.querySelector('#fecha_inicio').value;
        const fechaFin = document.querySelector('#fecha_fin').value;

        if (!fechaInicio || !fechaFin) {
            alert('Selecciona ambas fechas antes de descargar.');
            return;
        }

        // Refresca datos y luego exporta
        tabla.ajax.reload(() => {
            // Pequeño delay para asegurar que los datos estén cargados
            setTimeout(() => {
                tabla.button('.buttons-excel').trigger();
            }, 500);
        }, false);

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });
 });


        // 🔹 Descargar Excel y restablecer filtros
    // btnExcel.addEventListener('click', () => {
    //     tabla.ajax.reload(() => {
    //         setTimeout(() => {
    //             // 1 Genera el Excel
    //             tabla.button('.buttons-excel').trigger();

    //             // 2 Muestra alerta de éxito
    //             Swal.fire({
    //                 icon: "success",
    //                 title: "¡Reporte descargado!",
    //                 text: 'El reporte se descargó correctamente y se restablecieron los filtros.',
    //                 timer: 5000,  // opcional: cierra automáticamente después de 5 segundos
    //                 timerProgressBar: true

    //                 });

    //             // 3 Limpia los filtros
    //             fechaInicioInput.value = '';
    //             fechaFinInput.value = '';

    //             // 4 Vuelve a mostrar todos los datos sin filtros
    //             setTimeout(() => {
    //                 tabla.ajax.reload();
    //             }, 600);
    //         }, 500);
    //     }, false);

    //     modal.classList.add('hidden');
    //     modal.classList.remove('flex');
    // });