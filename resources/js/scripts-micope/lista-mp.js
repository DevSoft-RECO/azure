// Importar jQuery y DataTables v2
import $ from 'jquery';
import DataTable from 'datatables.net-dt';

// Usamos las variables globales definidas en el archivo Blade.
const OBTENER_FILTRADOS_URL = window.OBTENER_FILTRADOS_URL || '/reportes/lista-mp/data-filtrada'; 
const GENERAR_PDF_URL = window.GENERAR_PDF_URL || '/reportes/lista-mp/generar-pdf';
const REGISTRAR_SOLICITUD_URL = window.REGISTRAR_SOLICITUD_URL || '/reportes/lista-mp/registrar-solicitud'; 

$(document).ready(function () {

    // Define el mínimo de caracteres requerido para el filtro
    const MIN_CHARS_FOR_FILTER = 8; 

    // Estado para manejar temporalmente los datos
    let validacionState = {
        registros: [],
        nombreBuscado: '',
    };
    
    // Elementos del DOM para referencia rápida
    const $btnValidarGenerar = $('#btn-validar-generar');
    const ORIGINAL_BTN_TEXT = $btnValidarGenerar.html();

    // Contenedores de la Interfaz
    const $tableContainer = $('#table-container'); // ✅ Referencia al contenedor de la tabla
    const $validationStepsContainer = $('#validation-steps');
    const $step1Container = $('#step-1');
    const $step2Container = $('#step-2');

    // Elementos del Paso 1
    const $inputDocumento = $('#input-documento');
    const $selectTipoDocumento = $('#select-tipo-documento');

    // Inicializar DataTable
    const tabla = $('#listamp-table').DataTable({
// --- 🔑 PARÁMETROS CLAVE PARA LA OPTIMIZACIÓN ---
        processing: true, // Muestra el indicador de 'Cargando...'
        serverSide: true, // 🔥 ¡ESTO ACTIVA LA PAGINACIÓN Y FILTRADO BAJO DEMANDA!
        // -
        ajax: '/reportes/lista-mp/data',
        columns: [
            { data: 'iddatos' },
            { data: 'nombre' },
            { data: 'cui' },
            { data: 'pasaporte' },
            { data: 'nit' }
        ],
        order: [[0, 'asc']],
        responsive: true,
        // language: { url: '/js/es-ES.json' },
        language: { url: '/js/es-ES.json',
        searchPlaceholder: "Buscar persona por Nombre Completo",
        //  search: "",
         },
    });

    /**
     * 🔹 Obtener valor actual del buscador de la tabla
     */
    const getSearchValue = () => tabla.search()?.trim() || '';

// -------------------------------------------------------------
// FUNCIONES DE CONTROL DE FLUJO DE PASOS
// -------------------------------------------------------------

    /**
     * 🔹 Restablece el flujo de reporte (muestra tabla, oculta pasos, restaura botón principal).
     */
    const resetReportFlow = () => {
        // Restaurar visibilidad de la tabla
        $tableContainer.removeClass('hidden');

        // Ocultar el contenedor general de pasos
        $validationStepsContainer.addClass('hidden');
        $step1Container.removeClass('hidden'); 
        $step2Container.addClass('hidden'); 

        // Resetear el formulario del Paso 1
        $('#form-validacion-documento')[0].reset();
        $inputDocumento.prop('disabled', false); 
        $('#mensaje-validacion').addClass('hidden').text('');
        
        // Resetear el formulario del Paso 2
        $('#form-solicitud-autorizacion')[0].reset();
        $('#observacion-container').addClass('hidden');

        // Resetear el estado temporal
        validacionState = { registros: [], nombreBuscado: '' };

        // Restaurar botón principal
        $btnValidarGenerar.prop('disabled', false).html(ORIGINAL_BTN_TEXT);
    };

    /**
     * 🔹 Muestra el Paso 1 (Validación de Documento).
     */
    const showStep1 = () => {
        // Ocultar la tabla principal ✅ Lógica para ocultar la vista anterior
        $tableContainer.addClass('hidden');

        // Mostrar el flujo de pasos
        $validationStepsContainer.removeClass('hidden');
        $step1Container.removeClass('hidden');
        $step2Container.addClass('hidden');
        
        // Desplazarse hacia la sección de pasos
        $('html, body').animate({
            scrollTop: $validationStepsContainer.offset().top - 100
        }, 500);
    };


// -------------------------------------------------------------
// EVENTO: BOTÓN PRINCIPAL (Validar / Generar Reporte)
// -------------------------------------------------------------

    /**
     * 🔹 Evento principal: Obtiene datos filtrados y muestra el Paso 1.
     */
    $btnValidarGenerar.on('click', async () => {
        const nombreBuscado = getSearchValue();

        if (!nombreBuscado) {
            //  alert('⚠️ Primero debe ingresar un nombre o dato para buscar.');
                        Swal.fire({
                        icon: 'warning',
                        title: '¡Busqueda Vacia!',
                        html: 'Primero debe ingresar el NOMBRE COMPLETO a buscar',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                        // timer: 5000,  // opcional: cierra automáticamente después de 5 segundos
                        // timerProgressBar: true
                    });
            return;
        }

        if (nombreBuscado.length < MIN_CHARS_FOR_FILTER) {
            // alert(`⚠️ Ingrese un filtro más específico (mínimo ${MIN_CHARS_FOR_FILTER} caracteres) o un nombre y apellido para obtener los resultados.`);
                                    Swal.fire({
                        icon: 'warning',
                        title: '¡Datos Incompletos!',
                        html: 'Ingrese el nombre completo de la persona a buscar.',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false,
                         timer: 3000,  // opcional: cierra automáticamente después de 5 segundos
                        timerProgressBar: true
                    });
            return;
        }

        // 1. Desactivar botón y mostrar carga
        $btnValidarGenerar.prop('disabled', true).html('Cargando datos... ⏳'); 
        
        // Aseguramos que la tabla esté visible por si venimos de un error anterior sin resetear
        // Esto se quita si el flujo comienza con la tabla oculta, pero se mantiene por seguridad
        $tableContainer.removeClass('hidden'); 

        try {
            // 2. Enviar petición AJAX al servidor con el valor del filtro
            const response = await fetch(`${OBTENER_FILTRADOS_URL}?search=${encodeURIComponent(nombreBuscado)}`);
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Detalles del Error (Server):', errorText);
                throw new Error(`Error al obtener datos filtrados: HTTP ${response.status}. Ver consola.`);
            }

            const data = await response.json();
            const dataVisible = data.registros || [];

            // 3. Verificar resultados

            if (dataVisible.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin resultados',
                    html: `
                        No se encontraron registros en la base de datos para el nombre buscado.
                        <br><br>
                        ¿Desea continuar con la validación manual por CUI/NIT o Pasaporte?
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'No, cancelar',
                    allowOutsideClick: false,
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // ✅ Continuar con registros vacíos
                        validacionState = { registros: [], nombreBuscado: nombreBuscado };
                    } else {
                        // 🔄 Reiniciar si no desea continuar
                        resetReportFlow();
                    }
                });
            } else {
                validacionState = { registros: dataVisible, nombreBuscado: nombreBuscado };
            }

            // if (dataVisible.length === 0) {
            //     const confirmar = confirm(
            //         '⚠️ No se encontraron registros en la base de datos para el nombre buscado.\n\n¿Desea continuar con la validación manual (por CUI o Pasaporte)?'
            //     );

            //     if (!confirmar) {
            //         resetReportFlow(); // Reiniciar si no desea continuar
            //         return; 
            //     }
                
            //     // Continuar con registros vacíos si se confirma
            //     validacionState = { registros: [], nombreBuscado: nombreBuscado };
            // } else {
            //     validacionState = { registros: dataVisible, nombreBuscado: nombreBuscado };
            // }

            // 4. Mostrar el Paso 1 (Esta función ocultará la tabla: showStep1())
            showStep1();

        } catch (error) {
            console.error('Error al obtener los registros filtrados:', error);
            alert('❌ Error al obtener los registros filtrados: ' + error.message);
            // Si hay error, reinicia el flujo para que el usuario pueda volver a intentarlo
            resetReportFlow();
        } finally {
            // El botón principal se restaura en resetReportFlow si hay error.
            // Si no hay error, queda desactivado con el texto ORIGINAL_BTN_TEXT
            // y se restaurará tras el submit del Paso 1 o un reset.
            if ($validationStepsContainer.is(':hidden')) {
                $btnValidarGenerar.prop('disabled', false).html(ORIGINAL_BTN_TEXT);
            }
        }
    });

// -------------------------------------------------------------
// EVENTOS DEL PASO 1 (Validación de Documento)
// -------------------------------------------------------------
    
    /**
     * 🔹 Cambiar tipo de documento (habilita/deshabilita input)
     */
    $selectTipoDocumento.on('change', function () {
        if ($(this).val() === 'SinDocumento') {
            $inputDocumento.prop('disabled', true).val('');
        } else {
            $inputDocumento.prop('disabled', false);
        }
    });

    /**
     * 🔹 Confirmar y generar PDF (Flujo: Descarga Directa O Solicitud de Autorización)
     */
    $('#form-validacion-documento').on('submit', async (e) => {
        e.preventDefault(); 
        
        let documento = $inputDocumento.val().trim().replace(/\s+/g, '');
        let tipo_identificacion = $selectTipoDocumento.val();

        const $btnConfirmar = $('#btn-confirmar-cui');
        const originalBtnText = $btnConfirmar.html();
        
        $btnConfirmar.prop('disabled', true).html('<i class="w-4 h-4 inline mr-1 animate-spin"></i> Generando...');

        const { registros, nombreBuscado } = validacionState;
        
        if (tipo_identificacion !== 'SinDocumento' && !documento) {
            // alert('Debe ingresar un documento para validar.');
            Swal.fire({
            icon: 'warning',
            title: 'Método de Validación',
            html: 'No se ha ingresado ningun dato en el método de validación',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#2563eb',
            allowOutsideClick: false // evita que se cierre al hacer clic fuera
        });
            $btnConfirmar.prop('disabled', false).html(originalBtnText);
            return;
        }

        // Enviar datos al backend
        const formData = new FormData();
        const csrfTokenElement = document.querySelector('meta[name="csrf-token"]');
        if (csrfTokenElement) {
            formData.append('_token', csrfTokenElement.content);
        }
        
        formData.append('nombre_buscado', nombreBuscado);
        formData.append('registros', JSON.stringify(registros));
        formData.append('documento', documento || '');
        formData.append('tipo_identificacion', tipo_identificacion);

        try {
            const response = await fetch(GENERAR_PDF_URL, { 
                method: 'POST',
                body: formData
            });

            // Manejo de errores HTTP (4xx o 5xx)
            if (!response.ok) {
                const errorText = await response.text();
                let message = `HTTP ${response.status}`;
                try {
                    const json = JSON.parse(errorText);
                    if (json.errors) {
                        message = 'Error de validación: ' + Object.values(json.errors).flat().join('; ');
                    } else if (json.message) {
                        message = json.message;
                    }
                } catch {
                     // Si no es JSON, mensaje genérico
                }
                throw new Error(message);
            }

            // 3. DECISIÓN CRÍTICA: ¿JSON (Autorización) o BLOB (PDF)?
            const contentType = response.headers.get('content-type');

            if (contentType && contentType.includes('application/json')) {
                // Opción A: Es JSON -> Autorización Requerida (Paso 2)
                const result = await response.json();

                if (result.status === 'autorizacion_requerida') {
                    // Ocultar Paso 1
                    $step1Container.addClass('hidden');

                    // 3.1 Rellenar campos ocultos del Paso 2
                    $('#solicitud_pdf_path').val(result.pdf_path);
                    $('#solicitud_nombre_buscado').val(result.nombre_consultado);
                    $('#solicitud_documento').val(result.documento);
                    $('#solicitud_tipo_identificacion').val(tipo_identificacion);
                    $('#coincidence-message').text(result.mensaje || 'Se detectaron coincidencias que requieren autorización.');

                    // 3.2 Mostrar el Paso 2
                    $step2Container.removeClass('hidden');

                    // LLAMADA A NUEVA FUNCIÓN PARA RESUMEN
                    updateStep2Summary({
                        nombreBuscado: result.nombre_consultado,
                        documento: result.documento,
                        tipo_identificacion: tipo_identificacion,
                        registros: validacionState.registros
                    });

                    // alert(`✅ Coincidencia encontrada. ${result.mensaje}`);
                    Swal.fire({
                        icon: 'info',
                        title: 'Coincidencia encontrada',
                        html: result.mensaje, // viene del backend
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                        allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
                    });

                    
                    // Restaurar botón de confirmar a su estado original (aunque oculto)
                    $btnConfirmar.prop('disabled', false).html(originalBtnText);

                } else {
                     throw new Error('Respuesta JSON inesperada del servidor.');
                }
            } else {
                // Opción B: Es PDF (o Blob) -> Descarga Directa
                const blob = await response.blob();
                const fileUrl = URL.createObjectURL(blob);
                window.open(fileUrl, '_blank');
                
                // alert('✅ Reporte generado y descargado exitosamente.');
                    Swal.fire({
                        icon: 'success',
                        title: '¡Reporte Generado!',
                        html: '✅ Reporte generado y descargado exitosamente.<br>📌 Reporte guardado en los registros de búsquedas.',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: false
                        // timer: 5000,  // opcional: cierra automáticamente después de 5 segundos
                        // timerProgressBar: true
                    });

                // Reiniciar todo el flujo después de la descarga (Muestra la tabla)
                resetReportFlow();
            }

        } catch (error) {
            console.error('Error en el proceso de reporte:', error);
            alert('❌ Error en el proceso de reporte: ' + error.message);
            // Solo restaurar el botón de confirmar para permitir reintento en el Paso 1
            $btnConfirmar.prop('disabled', false).html(originalBtnText);
        } finally {
            // Restaurar el botón 'Validar/Generar'
            $btnConfirmar.prop('disabled', false).html('Generar PDF');

            $btnValidarGenerar.prop('disabled', false).html(ORIGINAL_BTN_TEXT);
        }
    });


// ----------------------------------------------------------------------
// EVENTOS DEL PASO 2 (Enviar Solicitud de Autorización)
// ----------------------------------------------------------------------

// ----------------------------------------------------------------------
// NUEVA IMPLEMENTACIÓN: Mostrar Resumen de Datos para Paso 2
// ----------------------------------------------------------------------
// Este bloque toma los datos que se van a enviar en la solicitud (nombre,
// documento, tipo de identificación, registros filtrados) y los muestra
// en la vista como un resumen visible para el usuario antes de enviar.
// También mantiene sincronizados los inputs ocultos del formulario.
const updateStep2Summary = ({ nombreBuscado, documento, tipo_identificacion, registros }) => {
    const $resumenContainer = $('#resumen-consulta');
    const $resumenDatos = $('#resumen-datos');

    $resumenDatos.empty();

    // Datos principales
    const datosPrincipales = [
        { label: 'Nombre', value: nombreBuscado },
        { label: 'Documento', value: documento || 'N/A' },
        { label: 'Tipo de Identificación', value: tipo_identificacion }
    ];

    datosPrincipales.forEach(d => {
        $resumenDatos.append(`
            <div class="bg-white dark:bg-gray-700 rounded-lg p-3 shadow flex flex-col">
                <span class="text-gray-500 text-sm">${d.label}</span>
                <span class="text-gray-900 dark:text-white font-medium">${d.value}</span>
            </div>
        `);
    });

    // Si hay registros, los agregamos también
    if (registros && registros.length) {
        registros.forEach(r => {
            $resumenDatos.append(`
                <div class="bg-blue-50 dark:bg-gray-600 rounded-lg p-3 shadow flex flex-col">
                    <span class="text-gray-500 text-sm">Coincidencia:</span>
                    <span class="text-gray-900 dark:text-white font-medium">${r.nombre} - CUI: ${r.cui || '-'} - Pasaporte: ${r.pasaporte || '-'} - NIT: ${r.nit || '-'}</span>
                </div>
            `);
        });
    }

    $resumenContainer.removeClass('hidden');
};

// ----------------------------------------------------------------------
// FIN NUEVA IMPLEMENTACIÓN
// ----------------------------------------------------------------------


    /**
     * 🔹 Mostrar/Ocultar campo de observación al marcar el checkbox
     */
    $('#checkbox-forzar-excepcion').on('change', function() {
        $('#observacion-container').toggleClass('hidden', !this.checked);
        if (!this.checked) {
            $('#observacion_cumplimiento').val('');
        }
    });

    /**
     * 🔹 Cancelar la solicitud (Volver al estado inicial y mostrar tabla)
     */
    $('#btn-cancelar-solicitud').on('click', resetReportFlow);


 
/**
 * 🔹 Enviar la Solicitud de Autorización al controlador
 *    ❗ Validación: obligatoria marcar checkbox y escribir observación
 */
$('#form-solicitud-autorizacion').on('submit', async (e) => {
    e.preventDefault();

    const $checkbox = $('#checkbox-forzar-excepcion');
    const $observacion = $('#observacion_cumplimiento');
    const $btnEnviar = $('#btn-enviar-solicitud');
    const originalText = $btnEnviar.html();

    // Validación obligatoria
    if (!$checkbox.is(':checked')) {
        // alert('⚠️ Debe marcar "Forzar Excepción / Incluir Observación" antes de enviar la solicitud.');
            Swal.fire({
                icon: 'warning',
                title: 'Proceso Incompleto',
                html: 'Debe marcar "Forzar Excepción / Incluir Observación" antes de enviar la solicitud.', // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
            });
        return;
    }

    if (!$observacion.val().trim()) {
        // alert('⚠️ Debe ingresar una observación antes de enviar la solicitud.');
            Swal.fire({
                icon: 'warning',
                title: 'Observacion Faltante',
                html: 'Debe ingresar una observación o comentario antes de enviar la solicitud.', // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
            });
        $observacion.focus();
        return;
    }

    $btnEnviar.prop('disabled', true).html('Enviando... 📤');

    const formData = new FormData(e.target);

    try {
        const response = await fetch(REGISTRAR_SOLICITUD_URL, {
            method: 'POST',
            body: formData
        });

        if (!response.ok) {
            const errorText = await response.text();
            let message = `HTTP ${response.status}`;

            try {
                const json = JSON.parse(errorText);
                message = json.message || 'Error desconocido del servidor.';
                if (json.errors) {
                    message = 'Error de validación: ' + Object.values(json.errors).flat().join('; ');
                }
            } catch {
                message = `Error en el servidor. Código: ${response.status}. Ver consola para detalles.`;
                console.error('Respuesta no JSON recibida:', errorText);
            }
            throw new Error(message);
        }

        const result = await response.json();

        if (result.status === 'success_solicitud') {
            // alert(result.mensaje);
            Swal.fire({
                icon: 'success',
                title: 'Solicitud Enviada',
                html: result.mensaje, // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
            }).then(() => {
                // Se ejecuta solo después de que el usuario presiona "Aceptar"
                window.location.reload();
            });

        } else {
            throw new Error(result.mensaje || 'Error al procesar la solicitud.');
        }

    } catch (error) {
        console.error('Error al enviar solicitud:', error);
        alert('❌ Error al enviar solicitud: ' + error.message);
    } finally {
        $btnEnviar.prop('disabled', false).html(originalText);
    }
});

    /**
     * 🔹 Ocultar alerta automáticamente (Si existe el componente x-alert)
     */
    const $alertSuccess = $('.alert-success-container'); 
    if ($alertSuccess.length) {
         setTimeout(() => $alertSuccess.fadeOut(500), 4000);
    }
    
    // Al cargar la página, asegurarse de que el flujo de pasos esté oculto por defecto
    resetReportFlow();
});
