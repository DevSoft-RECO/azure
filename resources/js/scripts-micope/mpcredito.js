// Importar jQuery y DataTables v2
import $ from 'jquery';
import DataTable from 'datatables.net-dt'; 

/**
 * Clase para gestionar el flujo de búsqueda, visualización y generación de PDF 
 * del Reporte Consolidado (MP + Crédito) con sistema de autorización.
 */
class ReporteConsolidadoConAutorizacion {
    // 1. Constantes y Propiedades de la Clase
    MIN_CHARS = 10; //minimo 8 caracteres para optimizar las busquedas o salta la alerta de datos incompeltos
    currentStep = 1;
    
    // Resultados de búsqueda
    resultsMP = [];
    resultsCreditos = [];

    // Referencias a elementos del DOM
    $searchInput = $('#input-search-consolidado');
    $searchButton = $('#btn-iniciar-busqueda');
    $searchSection = $('#content-step-1'); 
    $validationSteps = $('#validation-steps');
    $searchFeedback = $('#search-feedback');
    $docInput = $('#input-documento');
    $pdfButton = $('#btn-generar-pdf');
    $loadingFeedback = $('#pdf-loading-feedback');

    // Botones de navegación
    $btnToCreditos = $('#btn-to-creditos');
    $btnBackMP = $('#btn-back-mp');
    $btnToFinal = $('#btn-to-final');
    $btnNuevaBusqueda = $('#btn-nueva-busqueda');

    // 🔹 NUEVO: Elementos para el modal de autorización
    $modalAutorizacion = $('#modal-autorizacion');
    $formAutorizacion = $('#form-autorizacion');
    $forzarExcepcion = $('#forzar_excepcion');
    $observacionCumplimiento = $('#observacion_cumplimiento');
    $observacionGerencia = $('#observacion_gerencia');
    $btnEnviarAutorizacion = $('#btn-enviar-autorizacion');
    $btnCancelarAutorizacion = $('#btn-cancelar-autorizacion');

    // Datos temporales para autorización
    tempPdfData = null;
    // 🔹 NUEVA PROPIEDAD: Guardar el destinatario actual
    currentDestinatario = null;

    constructor() {
        this.initEventListeners();
        this.resetView();
    }

    /**
     * Restablece la vista al estado inicial (Paso 1: Buscar Persona).
     */
    resetView() {
        this.$validationSteps.addClass('hidden');
        this.$searchSection.removeClass('hidden');

        this.$searchInput.val('');
        this.$docInput.val('');
        this.$searchFeedback.addClass('hidden');
        this.$pdfButton.prop('disabled', true);

        this.resultsMP = [];
        this.resultsCreditos = [];
        this.renderTable([], 'table-mp');
        this.renderTable([], 'table-creditos');

        this.updateStepIndicator(1);
        
        // 🔹 NUEVO: Cerrar modal si está abierto
        this.closeModalAutorizacion();
    }

    /**
     * Actualiza el indicador de pasos vertical y la pestaña horizontal.
     */
    updateStepIndicator(step) {
        this.currentStep = step;
        
        if (step === 1) {
            this.$searchSection.removeClass('hidden');
            this.$validationSteps.addClass('hidden');
        } else {
            this.$searchSection.addClass('hidden');
            this.$validationSteps.removeClass('hidden');
        }

        for (let i = 1; i <= 4; i++) {
            const $icon = $(`#step-${i}-icon`);
            const $text = $(`#step-${i}-text`);
            
            $icon.removeClass('step-active step-completed step-pending text-[#1B365D] text-white text-gray-500');
            $text.removeClass('text-[#1B365D] font-medium text-gray-500');

            if (i < step) {
                $icon.addClass('step-completed');
                $text.addClass('text-gray-500');
            } else if (i === step) {
                $icon.addClass('step-active');
                $text.addClass('text-[#1B365D] font-medium');
            } else {
                $icon.addClass('step-pending');
                $text.addClass('text-gray-500');
            }
            
            const $line = $(`#line-${i}-${i+1}`);
            if ($line.length) {
                $line.removeClass('bg-gray-300 step-line-active').addClass(i < step ? 'step-line-active' : 'bg-gray-300');
            }
        }
    }

    /**
     * Muestra la pestaña de contenido especificada.
     */
    showTab(tabName) {
        $('.tab-content').addClass('hidden').hide(); 
        $(`#content-${tabName}`).removeClass('hidden').show(); 
        
        $('.tab-button').removeClass('active-tab');
        $(`[data-tab="${tabName}"]`).addClass('active-tab');

        const stepMap = { 'mp': 2, 'creditos': 3, 'final': 4 };
        if (stepMap[tabName]) {
            this.updateStepIndicator(stepMap[tabName]);
        }
    }

    /**
     * Genera la estructura HTML de la tabla para los resultados.
     */
    renderTable(data, tableId) {
        const $tableContainer = $(`#results-${tableId.replace('table-', '')}`);
        $tableContainer.empty();

        if (data.length === 0) {
            $tableContainer.html('<p class="text-gray-600 p-2 border rounded bg-yellow-50">No se encontraron coincidencias para esta busqueda.</p>');
            if (tableId === 'table-final') {
                this.$pdfButton.prop('disabled', true);
            }
            return;
        }

        if (tableId === 'table-mp' || tableId === 'table-creditos') {
             this.$pdfButton.prop('disabled', false);
        }
        
        let html = `
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Nombre</th>
                        <th class="px-4 py-2 text-left">CUI/DPI</th>
                        <th class="px-4 py-2 text-left">Pasaporte</th>
                        <th class="px-4 py-2 text-left">NIT</th>
                        <th class="px-4 py-2 text-left">Fuente</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">`;

        data.forEach(item => {
            html += `
                <tr class="bg-white dark:bg-gray-800">
                    <td class="px-4 py-2">${item.id || 'N/A'}</td>
                    <td class="px-4 py-2">${item.nombre}</td>
                    <td class="px-4 py-2">${item.documento || 'N/A'}</td> 
                    <td class="px-4 py-2">${item.pasaporte || 'N/A'}</td> 
                    <td class="px-4 py-2">${item.nit || 'N/A'}</td> 
                    <td class="px-4 py-2 font-semibold text-xs">${item.source}</td>
                </tr>
            `;
        });

        html += '</tbody></table>';
        $tableContainer.html(html);
    }

    // 🔹 NUEVO: MÉTODOS MEJORADOS PARA AUTORIZACIÓN

    /**
     * Muestra el modal de autorización con los datos del PDF
     */
    showModalAutorizacion(pdfData) {
        this.tempPdfData = pdfData;
        
        // Actualizar información en el modal
        $('#modal-nombre-consultado').text(pdfData.nombre_consultado);
        $('#modal-documento').text(pdfData.documento || 'N/A');
        $('#modal-destinatario').text(this.getDestinatarioText(pdfData.destinatario));
        
        // 🔹 GUARDAR el destinatario para usarlo en el toggle
        this.currentDestinatario = pdfData.destinatario;
        
        // Resetear formulario
        this.$formAutorizacion[0].reset();
        this.toggleObservaciones();
        
        // Mostrar modal
        this.$modalAutorizacion.removeClass('hidden');
    }

    /**
     * Cierra el modal de autorización
     */
    closeModalAutorizacion() {
        this.$modalAutorizacion.addClass('hidden');
        this.tempPdfData = null;
        this.currentDestinatario = null;
    }

    /**
     * Obtiene texto descriptivo del destinatario
     */
    getDestinatarioText(destinatario) {
        const textos = {
            'cumplimiento': 'Área de Cumplimiento',
            'gerencia': 'Jefe de Agencia',
            'ambos': 'Cumplimiento y Jefe de Agencia'
        };
        return textos[destinatario] || destinatario;
    }

    /**
     * Muestra/oculta campos de observación según checkbox Y destinatario
     */
    toggleObservaciones() {
        if (this.$forzarExcepcion.is(':checked')) {
            // 🔹 MOSTRAR solo los campos correspondientes al destinatario
            this.mostrarCamposPorDestinatario(this.currentDestinatario);
        } else {
            // 🔹 OCULTAR todos los campos
            $('.campo-observacion').addClass('hidden');
        }
    }

    /**
     * Muestra solo los campos de observación correspondientes al destinatario
     */
    mostrarCamposPorDestinatario(destinatario) {
        // Primero ocultar todos los campos
        $('.campo-observacion').addClass('hidden');
        
        // Luego mostrar solo los correspondientes
        switch(destinatario) {
            case 'cumplimiento':
                $('#campo-observacion-cumplimiento').removeClass('hidden');
                break;
            case 'gerencia':
                $('#campo-observacion-gerencia').removeClass('hidden');
                break;
            case 'ambos':
                $('#campo-observacion-cumplimiento').removeClass('hidden');
                $('#campo-observacion-gerencia').removeClass('hidden');
                break;
        }
    }

    /**
     * 🔹 NUEVO: Valida que las observaciones sean obligatorias según el destinatario
     */
    validarObservaciones() {
        const forzarExcepcion = this.$forzarExcepcion.is(':checked');
        
        if (!forzarExcepcion) {
            // alert('⚠️ Debe marcar "Forzar Excepción" y agregar observaciones para enviar la solicitud.');
            Swal.fire({
                icon: 'warning',
                title: 'Proceso Incompleto',
                html: 'Debe marcar "Forzar Excepción" para continuar con la solicitud.', // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
            });
            this.$forzarExcepcion.focus();
            return false;
        }
        
        if ((this.currentDestinatario === 'cumplimiento' || this.currentDestinatario === 'ambos') && 
            !this.$observacionCumplimiento.val().trim()) {
            // alert('⚠️ La observación para Cumplimiento es obligatoria.');
            Swal.fire({
                icon: 'warning',
                title: 'Observacion Faltante',
                html: 'La observación para Cumplimiento es obligatoria.', // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
            });
            this.$observacionCumplimiento.focus();
            return false;
        }
        
        if ((this.currentDestinatario === 'gerencia' || this.currentDestinatario === 'ambos') && 
            !this.$observacionGerencia.val().trim()) {
            // alert('⚠️ La observación para Jefe de Agencia es obligatoria.');
            Swal.fire({
                icon: 'warning',
                title: 'Observacion Faltante',
                html: 'La observación para Jefe de Agencia es obligatoria.', // viene del backend
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb', // azul corporativo (opcional)
                allowOutsideClick: false,
                        // timer: 6000,
                        // timerProgressBar: true
            });
            this.$observacionGerencia.focus();
            return false;
        }
        
        return true;
    }

    /**
     * 🔹 MODIFICADO: Envía la solicitud de autorización al servidor (ahora incluye PDF generation)
     */
    async enviarSolicitudAutorizacion() {
        if (!this.tempPdfData) {
            alert('Error: No hay datos para enviar.');
            return;
        }

        // 🔹 NUEVO: Validar observaciones obligatorias
        if (!this.validarObservaciones()) {
            return;
        }

        const searchVal = this.$searchInput.val().trim();
        const documento = this.$docInput.val().trim();
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        
        this.$btnEnviarAutorizacion.prop('disabled', true).text('Enviando Solicitud...');

        try {
            const formData = new FormData();
            formData.append('_token', csrfToken); 
            formData.append('nombre_buscado', searchVal);
            formData.append('documento', documento);
            formData.append('tipo_identificacion', 'CUI');
            formData.append('registros_mp_busqueda', JSON.stringify(this.resultsMP));
            formData.append('registros_creditos_busqueda', JSON.stringify(this.resultsCreditos));
            
            // 🔹 NUEVO: Incluir observaciones en la generación del PDF
            formData.append('forzar_excepcion', this.$forzarExcepcion.is(':checked') ? '1' : '0');
            formData.append('observacion_cumplimiento', this.$observacionCumplimiento.val() || '');
            formData.append('observacion_gerencia', this.$observacionGerencia.val() || '');
            formData.append('destinatario', this.currentDestinatario);

            const response = await fetch(window.GENERAR_PDF_DECISION_URL, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.status === 'success_solicitud') {
                // alert('consola ' + result.mensaje);
                Swal.fire({
                    icon: 'info',
                    title: '¡Proceso Completado!',
                    html: result.mensaje,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#2563eb',
                    allowOutsideClick: false // evita que se cierre al hacer clic fuera
                });
                this.closeModalAutorizacion();
                this.resetView(); // Volver al inicio
            } else {
                throw new Error(result.mensaje || 'Error al procesar la solicitud');
            }

        } catch (error) {
            console.error('Error al enviar solicitud:', error);
            alert('❌ Error al enviar la solicitud: ' + error.message);
        } finally {
            this.$btnEnviarAutorizacion.prop('disabled', false).text('Enviar Solicitud');
        }
    }

    // 🔹 MÉTODOS MEJORADOS PARA EL NUEVO FLUJO

    async handleGeneratePdfClick() {
        const searchVal = this.$searchInput.val().trim();
        const documento = this.$docInput.val().trim();
        
        if (!documento) {
            // alert("⚠️ Es obligatorio ingresar el CUI/DPI para la validación estricta.");
            Swal.fire({
                icon: 'warning',
                title: '¡Datos Incompletos ⚠️!',
                html: ' Es obligatorio ingresar el CUI/DPI para la validación estricta.',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                timer: 3000,  // opcional: cierra automáticamente después de 5 segundos
                timerProgressBar: true
                    });
            this.$docInput.focus();
            return;
        }

        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        if (!csrfToken) {
            alert("Error de seguridad: Token CSRF no encontrado.");
            return;
        }
        
        this.$pdfButton.prop('disabled', true).text('Generando...');
        this.$loadingFeedback.removeClass('hidden');

        const formData = new FormData();
        formData.append('_token', csrfToken); 
        formData.append('nombre_buscado', searchVal);
        formData.append('documento', documento);
        formData.append('tipo_identificacion', 'CUI');
        formData.append('registros_mp_busqueda', JSON.stringify(this.resultsMP));
        formData.append('registros_creditos_busqueda', JSON.stringify(this.resultsCreditos));

        try {
            const response = await fetch(window.GENERAR_PDF_DECISION_URL, {
                method: 'POST',
                body: formData
            });

            // 🔹 MEJORA CRÍTICA: Manejar ambos tipos de respuesta
            const contentType = response.headers.get('content-type') || '';

            if (contentType.includes('application/json')) {
                // Es JSON (autorización requerida)
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.mensaje || `HTTP ${response.status}`);
                }

                if (result.status === 'autorizacion_requerida') {
                    // alert('✅ ' + result.mensaje);
                        Swal.fire({
                            icon: 'warning',
                            title: '¡Autorización Requerida!',
                            text: result.mensaje,
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#3085d6',

                        });
                    this.showModalAutorizacion(result);
                } 
                // } else if (result.status === 'success_solicitud') {
                //     // 🔹 NUEVO: Manejar respuesta de éxito directa
                //     alert('✅ ' + result.mensaje); //no se que deberia de imprimir esto, pense que era al descargar salga el mensaje
                //     this.resetView();
                // } 
                else {
                    console.error('Respuesta JSON inesperada:', result);
                    alert('❌ Respuesta inesperada del servidor: ' + (result.mensaje || 'Estado desconocido'));
                }

            } else if (contentType.includes('application/pdf') || contentType.includes('application/octet-stream')) {
                // Es PDF (descarga directa)
                // alert('✅ reprote y decarga generado corretamente'); //agregye la alerta ca y funciona al descargr el mensaej
                        Swal.fire({
                            icon: 'success',
                            title: '¡Proceso Completado!',
                            html: `No se encontraron registros al validar.
                                    <br><br>
                                    ¡Se genero el pdf y se guardo el registro de busqueda!
                                `,
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#3085d6',

                        });
                const blob = await response.blob();
                
                if (!response.ok) {
                    // Si hay error en la respuesta PDF
                    const errorText = await blob.text();
                    throw new Error(`Error ${response.status}: No se pudo generar el PDF`);
                }
                
                const fileUrl = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = fileUrl;
                link.download = 'reporte_mp_credito_consolidado.pdf';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Liberar memoria
                setTimeout(() => URL.revokeObjectURL(fileUrl), 100);
                
                // Volver al inicio después de descargar
                setTimeout(() => this.resetView(), 1500);
                
            } else {
                // Tipo de contenido desconocido
                const text = await response.text();
                console.error('Respuesta inesperada:', text.substring(0, 200));
                throw new Error(`Tipo de contenido no manejado: ${contentType}`);
            }

        } catch (error) {
            console.error('Error en la generación del PDF:', error);
            
            // 🔹 MEJORA: Mensaje de error más específico
            if (error.message.includes('Unexpected token') || error.message.includes('JSON')) {
                alert('❌ Error: El servidor devolvió una respuesta inesperada. Contacte al administrador.');
            } else {
                alert('❌ Error al generar el reporte: ' + error.message);
            }
        } finally {
            this.$pdfButton.prop('disabled', false).html('<i class="fas fa-file-pdf mr-2"></i> Generar Reporte Consolidado PDF');
            this.$loadingFeedback.addClass('hidden');
        }
    }

    async executeSearch(url, searchVal, resultsStoreName) {
        const searchName = resultsStoreName === 'MP' ? 'Lista MP' : 'Lista Créditos';
        
        try {
            console.log(`Llamando a: ${url}?search=${encodeURIComponent(searchVal)}`);

            const response = await fetch(`${url}?search=${encodeURIComponent(searchVal)}`);
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error(`Detalles del Error ${response.status}:`, errorText);
                throw new Error(`HTTP ${response.status} en búsqueda de ${searchName}. Ver consola.`);
            }
            
            const data = await response.json();
            
            if (resultsStoreName === 'MP') {
                this.resultsMP = data.registros;
                this.renderTable(this.resultsMP, 'table-mp');
            } else {
                this.resultsCreditos = data.registros;
                this.renderTable(this.resultsCreditos, 'table-creditos');
            }
            return true;
        } catch (error) {
            console.error(`Error de conexión al buscar en ${searchName}:`, error);
            alert(`❌ Error al obtener datos de ${searchName}. Revise la consola.`);
            return false;
        }
    }

    async handleSearchClick() {
        const searchVal = this.$searchInput.val().trim();
        // mensaje en sonsolo por set aler2
        // if (searchVal.length < this.MIN_CHARS) {
        //     this.$searchFeedback.removeClass('hidden').text(`⚠️ Ingrese el Nombre Completo (mínimo ${this.MIN_CHARS} caracteres).`);
        //     this.$validationSteps.addClass('hidden');
        //     return;
        // }

        //Valida que se ingrese al menos 3 caracteres para
        //no saturar la busqueda y afecte el rednimiento
        if (searchVal.length < this.MIN_CHARS) {
            Swal.fire({
                icon: 'warning',
                title: 'Datos Icompletos',
                // text: `Ingrese un filtro más específico (mínimo ${this.MIN_CHARS} caracteres).`,
                text: `Porfavor Ingrese el Nombre Completo.`,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#3085d6',
                background: '#fff',
                timer: 4000,
                timerProgressBar: true,
            });
            this.$validationSteps.addClass('hidden');
            return;
        }

        
        this.$searchFeedback.addClass('hidden');
        this.$searchButton.prop('disabled', true).text('Buscando...');

        this.updateStepIndicator(1);

        const successMP = await this.executeSearch(window.BUSCAR_MP_URL, searchVal, 'MP');
        const successCreditos = await this.executeSearch(window.BUSCAR_CREDITOS_URL, searchVal, 'CREDITOS');

        if (successMP || successCreditos) {
            this.showTab('mp');
        } else {
            this.$searchFeedback.removeClass('hidden').text('⚠️ No se encontraron coincidencias en ninguna lista. Intente con otro filtro.');
            this.$validationSteps.addClass('hidden');
            this.updateStepIndicator(1);
        }

        this.$searchButton.prop('disabled', false).html('<i class="fas fa-search mr-2"></i> Iniciar Búsquedas');
    }

    /**
     * Asigna todos los manejadores de eventos.
     */
    initEventListeners() {
        // Eventos de búsqueda y navegación
        this.$searchButton.on('click', () => this.handleSearchClick());
        this.$btnToCreditos.on('click', () => this.showTab('creditos'));
        this.$btnBackMP.on('click', () => this.showTab('mp'));
        this.$btnToFinal.on('click', () => this.showTab('final'));
        this.$btnNuevaBusqueda.on('click', () => this.resetView());
        this.$pdfButton.on('click', () => this.handleGeneratePdfClick());
        this.$docInput.on('input', () => {
            this.$pdfButton.prop('disabled', this.$docInput.val().trim().length === 0);
        });
        $('.tab-button').on('click', (e) => {
            const tabName = $(e.currentTarget).data('tab');
            this.showTab(tabName);
        });

        // 🔹 NUEVOS EVENTOS PARA AUTORIZACIÓN
        this.$forzarExcepcion.on('change', () => this.toggleObservaciones());
        this.$btnEnviarAutorizacion.on('click', () => this.enviarSolicitudAutorizacion());
        this.$btnCancelarAutorizacion.on('click', () => this.closeModalAutorizacion());
        
        // Cerrar modal al hacer clic fuera
        this.$modalAutorizacion.on('click', (e) => {
            if (e.target === this.$modalAutorizacion[0]) {
                this.closeModalAutorizacion();
            }
        });
    }
}

// Inicialización de la clase cuando el DOM está listo
$(document).ready(function () {
    new ReporteConsolidadoConAutorizacion();
});