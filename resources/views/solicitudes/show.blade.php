@extends('layouts.layout')

@section('content')

<div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">

    {{-- Contenedor principal --}}
    <div class="bg-white dark:bg-[#0f172a] rounded-xl shadow-2xl border border-gray-100 dark:border-gray-800 overflow-hidden">

        {{-- 🟦 Encabezado Dinámico --}}
        <div class="relative p-6 sm:p-8 border-b dark:border-gray-700 bg-gradient-to-r from-[#013d7b] to-[#015f9b] dark:from-[#1a202c] dark:to-[#2d3748] text-white">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0">
                
                {{-- Título --}}
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                        Solicitud #{{ $solicitud->id }}
                    </h1>
                    <p class="text-gray-200 dark:text-gray-400 text-sm sm:text-base mt-1">
                        Detalle de Gestión MP o MP + Créditos
                    </p>
                </div>

                {{-- Estado General y Botón Regresar --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center space-y-2 sm:space-y-0 sm:space-x-3 w-full sm:w-auto">
                    <span class="px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-bold rounded-full uppercase tracking-wider 
                        @if($solicitud->autorizacion_completa) bg-[#5aba03] text-white shadow-lg
                        @elseif($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado') bg-red-600 text-white shadow-lg
                        @else bg-yellow-500 text-gray-900 shadow-lg @endif">
                        {{ ucfirst($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado' ? 'Rechazada' : ($solicitud->autorizacion_completa ? 'Autorizada' : 'Pendiente')) }}
                    </span>
                    <a href="{{ route('solicitudes.index') }}"
                        class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors text-xs sm:text-sm font-medium w-full sm:w-auto justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> Regresar
                    </a>
                </div>
            </div>
        </div>

        {{-- Contenido principal de la vista --}}
        <div class="p-4 sm:p-6 lg:p-8">

            <div class="grid lg:grid-cols-3 gap-6 lg:gap-8">
                
                {{-- Columna 1 & 2: Información General, Flujo y Acciones (ocupa 2/3 del ancho) --}}
                <div class="lg:col-span-2 space-y-6">
                    
                    {{-- 1. Información General --}}
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold mb-4 text-[#013d7b] dark:text-[#5aba03] flex items-center">
                            <i class="fas fa-file-alt mr-3 text-lg opacity-75"></i> Datos de la Solicitud
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm leading-relaxed">
                            {{-- Bloque Solicitante --}}
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 font-medium text-xs uppercase tracking-wide">Generada por</p>
                                <p class="text-gray-900 dark:text-gray-100 font-semibold mt-1">{{ $solicitud->usuario->nombre ?? '---' }}</p>
                            </div>
                            {{-- Bloque Agencia --}}
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 font-medium text-xs uppercase tracking-wide">Agencia Solicitante</p>
                                <p class="text-gray-900 dark:text-gray-100 font-semibold mt-1">{{ $solicitud->agencia->nombre ?? '---' }}</p>
                            </div>
                            {{-- Bloque Destinatario --}}
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 font-medium text-xs uppercase tracking-wide">Áreas de Autorización</p>
                                <p class="text-gray-900 dark:text-gray-100 font-semibold mt-1 capitalize">{{ $solicitud->destinatario ?? '---' }}</p>
                            </div>
                            {{-- Bloque Creación --}}
                            <div>
                                <p class="text-gray-500 dark:text-gray-400 font-medium text-xs uppercase tracking-wide">Fecha de Creación</p>
                                <p class="text-gray-900 dark:text-gray-100 mt-1">{{ $solicitud->created_at->format('d/m/Y H:i') ?? '---' }}</p>
                            </div>
                            {{-- Bloque Actualización --}}
                            <div class="sm:col-span-2 lg:col-span-1">
                                <p class="text-gray-500 dark:text-gray-400 font-medium text-xs uppercase tracking-wide">Fecha de Autorización/Rechazo</p>
                                <p class="text-gray-900 dark:text-gray-100 mt-1">{{ $solicitud->updated_at->format('d/m/Y H:i') ?? '---' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Flujo de Aprobación --}}
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold mb-4 text-[#013d7b] dark:text-[#5aba03] flex items-center">
                            <i class="fas fa-sitemap mr-3 text-lg opacity-75"></i> Fases de Aprobación y Comentarios
                        </h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            {{-- Tarjeta de Estado Cumplimiento --}}
                            <div class="p-4 rounded-lg border-l-4 shadow-sm 
                                @if($solicitud->estado_cumplimiento == 'autorizado') border-green-500 bg-green-50 dark:bg-green-900/10
                                @elseif($solicitud->estado_cumplimiento == 'rechazado') border-red-500 bg-red-50 dark:bg-red-900/10
                                @else border-yellow-500 bg-yellow-50 dark:bg-yellow-900/10 @endif">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-bold text-sm text-gray-900 dark:text-gray-100">Área de Cumplimiento</h3>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full uppercase
                                        @if($solicitud->estado_cumplimiento == 'autorizado') bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-100
                                        @elseif($solicitud->estado_cumplimiento == 'rechazado') bg-red-200 text-red-800 dark:bg-red-700 dark:text-red-100
                                        @else bg-yellow-200 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100 @endif">
                                        {{ ucfirst($solicitud->estado_cumplimiento ?? 'Pendiente') }}
                                    </span>
                                </div>
                                {{-- Comentarios --}}
                                @if($solicitud->observacion_cumplimiento)
                                    <p class="text-xs text-gray-700 dark:text-gray-300 mt-2"><strong class="text-gray-600 dark:text-gray-400">Justificación:</strong> {{ $solicitud->observacion_cumplimiento }}</p>
                                @endif
                                @if($solicitud->mensaje_autorizacionC || $solicitud->mensaje_rechazadoC)
                                    <p class="text-xs italic mt-2 text-gray-600 dark:text-gray-400">
                                        <strong>Comentario:</strong>  {{ $solicitud->mensaje_autorizacionC ?? $solicitud->mensaje_rechazadoC }}
                                    </p>
                                @endif
                            </div>

                            {{-- Tarjeta de Estado Jefe de Agencia --}}
                            <div class="p-4 rounded-lg border-l-4 shadow-sm 
                                @if($solicitud->estado_gerencia == 'autorizado') border-green-500 bg-green-50 dark:bg-green-900/10
                                @elseif($solicitud->estado_gerencia == 'rechazado') border-red-500 bg-red-50 dark:bg-red-900/10
                                @else border-yellow-500 bg-yellow-50 dark:bg-yellow-900/10 @endif">
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="font-bold text-sm text-gray-900 dark:text-gray-100">Jefe de Agencia</h3>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full uppercase
                                        @if($solicitud->estado_gerencia == 'autorizado') bg-green-200 text-green-800 dark:bg-green-700 dark:text-green-100
                                        @elseif($solicitud->estado_gerencia == 'rechazado') bg-red-200 text-red-800 dark:bg-red-700 dark:text-red-100
                                        @else bg-yellow-200 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100 @endif">
                                        {{ ucfirst($solicitud->estado_gerencia ?? 'Pendiente') }}
                                    </span>
                                </div>
                                {{-- Comentarios --}}
                                @if($solicitud->observacion_gerencia)
                                    <p class="text-xs text-gray-700 dark:text-gray-300 mt-2"><strong class="text-gray-600 dark:text-gray-400">Justificación:</strong> {{ $solicitud->observacion_gerencia }}</p>
                                @endif
                                @if($solicitud->mensaje_autorizacionJ || $solicitud->mensaje_rechazadoJ)
                                    <p class="text-xs italic mt-2 text-gray-600 dark:text-gray-400">
                                    <strong>Comentario:</strong> {{ $solicitud->mensaje_autorizacionJ ?? $solicitud->mensaje_rechazadoJ }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- 3. Acciones de Aprobación/Rechazo --}}
                    @canany(['actualizar-solicitudes-cumplimiento', 'actualizar-solicitudes-agencia'])
                    <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-bold mb-4 text-[#013d7b] dark:text-[#5aba03] flex items-center">
                            <i class="fas fa-check-double mr-3 text-lg opacity-75"></i> Gestión de la Solicitud
                        </h2>
                        <div class="flex flex-wrap gap-3">
                            @can('actualizar-solicitudes-cumplimiento')
                                @if(!$solicitud->estado_cumplimiento || $solicitud->estado_cumplimiento === 'pendiente')
                                    <button data-tipo="cumplimiento" data-estado="autorizado" class="btn-accion flex items-center px-4 py-2 bg-[#5aba03] hover:bg-[#4aa002] text-white rounded-md text-sm font-medium shadow-sm transition transform hover:scale-[1.02] active:scale-[0.98]">
                                        <i class="fas fa-thumbs-up mr-2"></i> Autorizar (Cumplimiento)
                                    </button>
                                    <button data-tipo="cumplimiento" data-estado="rechazado" class="btn-accion flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm font-medium shadow-sm transition transform hover:scale-[1.02] active:scale-[0.98]">
                                        <i class="fas fa-thumbs-down mr-2"></i> Rechazar (Cumplimiento)
                                    </button>
                                @endif
                            @endcan

                            @can('actualizar-solicitudes-agencia')
                                @if(!$solicitud->estado_gerencia || $solicitud->estado_gerencia === 'pendiente')
                                    <button data-tipo="gerencia" data-estado="autorizado" class="btn-accion flex items-center px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-md text-sm font-medium shadow-sm transition transform hover:scale-[1.02] active:scale-[0.98]">
                                        <i class="fas fa-clipboard-check mr-2"></i> Autorizar (Jefe de Agencia)
                                    </button>
                                    <button data-tipo="gerencia" data-estado="rechazado" class="btn-accion flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm font-medium shadow-sm transition transform hover:scale-[1.02] active:scale-[0.98]">
                                        <i class="fas fa-times-circle mr-2"></i> Rechazar (Jefe de Agencia)
                                    </button>
                                @endif
                            @endcan
                        </div>
                    </div>
                    @endcanany

                    {{-- 4. Alertas de Estado Final --}}
                    <div class="space-y-4">
                        @if($solicitud->autorizacion_completa)
                            @can('descargar-solicitudes-pdf')
                                <div class="p-4 bg-green-100 dark:bg-green-900/20 text-green-800 dark:text-green-400 rounded-lg border border-green-300 dark:border-green-700 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-sm">
                                    <p class="font-semibold flex items-center text-sm"><i class="fas fa-file-pdf mr-3 text-lg"></i> Solicitud autorizada. Descargue el documento final.</p>
                                    <a href="{{ route('solicitudes.descargar', $solicitud) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-md text-sm shadow-md transition font-bold whitespace-nowrap">
                                        <i class="fas fa-download mr-2"></i> Descargar PDF
                                    </a>
                                </div>
                            @endcan
                        @elseif($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado')
                            <div class="p-4 bg-red-100 dark:bg-red-900/20 text-red-800 dark:text-red-400 rounded-lg border border-red-300 dark:border-red-700 shadow-sm">
                                <p class="font-semibold flex items-center text-sm"><i class="fas fa-exclamation-triangle mr-3 text-lg"></i> Solicitud rechazada por una de las áreas.</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                {{-- Columna 3: Visor PDF Compacto + Botón de Expansión --}}
                @if($solicitud->pdf_path)
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 sm:p-6 sticky top-4">
                            <h2 class="text-lg sm:text-xl font-bold mb-4 text-[#013d7b] dark:text-[#5aba03] flex items-center">
                                <i class="fas fa-paperclip mr-3 text-lg opacity-75"></i> Documento adjunto
                            </h2>
                            
                            {{-- Contenedor del visor compacto --}}
                            <div id="pdf-viewer-compact"
                                 class="border border-gray-300 dark:border-gray-700 rounded-lg shadow-md bg-gray-100 dark:bg-gray-800 p-3 flex justify-center items-center overflow-hidden cursor-pointer min-h-[300px]"
                                 style="max-height: 400px;">
                                <canvas id="pdf-canvas-compact" class="bg-white rounded-sm shadow max-w-full"></canvas>
                            </div>

                            <button id="expand-pdf"
                                class="mt-4 w-full flex items-center justify-center px-4 py-3 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-md text-sm font-bold shadow-md transition transform hover:scale-[1.01] active:scale-[0.99]">
                                <i class="fas fa-expand-alt mr-2"></i> Ver PDF en Pantalla Completa
                            </button>
                        </div>
                    </div>
                @endif

            </div> {{-- Fin contenido principal del detalle --}}
        </div>
    </div>
</div>

{{-- 🔹 Modal de Comentario --}}
<div id="modal-comentario"
    class="fixed inset-0 bg-black/60 hidden z-[99] flex items-center justify-center p-4">
    <div
        class="bg-white dark:bg-gray-900 rounded-xl p-6 w-full max-w-md shadow-2xl transform transition-all scale-100 border border-[#013d7b] dark:border-[#5aba03]">
        <h2 class="text-xl font-bold mb-4 text-[#013d7b] dark:text-[#5aba03] text-center border-b pb-3">
            <i class="fas fa-comment-dots mr-2"></i> Agregar Comentario
        </h2>
        <form id="form-comentario" method="POST" action="{{ route('solicitudes.actualizar', $solicitud) }}">
            @csrf @method('PUT')
            <input type="hidden" name="tipo" id="tipo">
            <input type="hidden" name="estado" id="estado">
            <textarea name="comentario" id="comentario" rows="4"
                class="w-full p-3 rounded-lg border-2 border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-2 focus:ring-[#013d7b] dark:focus:ring-[#5aba03] outline-none resize-none placeholder-gray-500"
                placeholder="Escribe tu comentario de autorización o rechazo... (Opcional)"></textarea>
            <div class="mt-5 flex justify-end gap-3">
                <button type="button" id="cancelar"
                    class="px-5 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-md transition font-medium">
                    Cancelar
                </button>
                <button type="submit"
                    class="px-5 py-2 bg-[#013d7b] hover:bg-[#012a52] dark:bg-[#5aba03] dark:hover:bg-[#4aa002] text-white rounded-md transition font-bold">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 🚀 Modal de Visor PDF a Pantalla Completa --}}
<div id="modal-pdf-fullscreen"
    class="fixed inset-0 bg-black/90 hidden z-[100] flex flex-col p-4">
    
    <div class="flex justify-between items-center pb-4">
        <h2 class="text-lg sm:text-xl font-bold text-white flex items-center">
            <i class="fas fa-file-pdf mr-2"></i> Vista previa del documento
        </h2>
        <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-300 hidden sm:inline">Presione ESC para salir</span>
            <button id="close-pdf" class="text-white hover:text-red-400 text-2xl transition">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    {{-- Controles de navegación --}}
    <div class="flex justify-center items-center space-x-4 pb-4">
        <button id="prev-page" class="px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-md disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="fas fa-chevron-left"></i>
        </button>
        <span id="page-num" class="text-white font-medium">Página 1 de 1</span>
        <button id="next-page" class="px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-md disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    {{-- Contenedor del PDF --}}
    <div id="pdf-viewer-fullscreen"
         class="flex-1 bg-white rounded-lg shadow-xl overflow-auto p-4 flex justify-center items-start">
        <canvas id="pdf-canvas-fullscreen" class="bg-white rounded-sm shadow max-w-full"></canvas>
    </div>
</div>

{{-- Cargar PDF.js --}}
@if($solicitud->pdf_path)
    <script type="module" src="https://mozilla.github.io/pdf.js/build/pdf.mjs"></script>

    <script type="module">
        import * as pdfjsLib from "https://mozilla.github.io/pdf.js/build/pdf.mjs";

        pdfjsLib.GlobalWorkerOptions.workerSrc = "https://mozilla.github.io/pdf.js/build/pdf.worker.mjs";
        const pdfUrl = "{{ asset($solicitud->pdf_path) }}";
        
        let pdfDoc = null;
        let currentPage = 1;

        // Función para renderizar el PDF en un Canvas dado
        async function renderPDF(canvasId, pageNum = 1, scaleFactor = null, containerId = null) {
            if (!pdfDoc) {
                pdfDoc = await pdfjsLib.getDocument(pdfUrl).promise;
            }

            const canvas = document.getElementById(canvasId);
            const context = canvas.getContext("2d");

            if (!pdfDoc || !canvas) return;

            const page = await pdfDoc.getPage(pageNum);
            
            let scale;
            if (scaleFactor !== null) {
                scale = scaleFactor;
            } else if (containerId) {
                const container = document.getElementById(containerId);
                const viewport = page.getViewport({ scale: 1 });
                scale = (container.clientWidth - 40) / viewport.width;
            } else {
                scale = 1.0;
            }

            const viewport = page.getViewport({ scale });

            canvas.height = viewport.height;
            canvas.width = viewport.width;
            
            const renderContext = { canvasContext: context, viewport: viewport };
            await page.render(renderContext).promise;
            
            // Actualizar controles de navegación
            if (document.getElementById('page-num')) {
                document.getElementById('page-num').textContent = `Página ${currentPage} de ${pdfDoc.numPages}`;
                document.getElementById('prev-page').disabled = currentPage <= 1;
                document.getElementById('next-page').disabled = currentPage >= pdfDoc.numPages;
            }
        }
        
        // --- Renderizado Inicial Compacto ---
        renderPDF('pdf-canvas-compact', 1, null, 'pdf-viewer-compact');

        // --- Lógica del Modal Fullscreen ---
        document.getElementById('expand-pdf').addEventListener('click', () => {
            document.getElementById('modal-pdf-fullscreen').classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            currentPage = 1;
            renderPDF('pdf-canvas-fullscreen', currentPage, 1.6);
        });

        document.getElementById('close-pdf').addEventListener('click', () => {
            document.getElementById('modal-pdf-fullscreen').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        });

        // Navegación de páginas
        document.getElementById('prev-page').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderPDF('pdf-canvas-fullscreen', currentPage, 1.6);
            }
        });

        document.getElementById('next-page').addEventListener('click', () => {
            if (currentPage < pdfDoc.numPages) {
                currentPage++;
                renderPDF('pdf-canvas-fullscreen', currentPage, 1.6);
            }
        });
        
        // Eventos de teclado
        document.addEventListener('keydown', (e) => {
            const modalOpen = !document.getElementById('modal-pdf-fullscreen').classList.contains('hidden');
            
            if (modalOpen) {
                if (e.key === 'Escape') {
                    document.getElementById('close-pdf').click();
                } else if (e.key === 'ArrowLeft' && currentPage > 1) {
                    currentPage--;
                    renderPDF('pdf-canvas-fullscreen', currentPage, 1.6);
                } else if (e.key === 'ArrowRight' && currentPage < pdfDoc.numPages) {
                    currentPage++;
                    renderPDF('pdf-canvas-fullscreen', currentPage, 1.6);
                }
            }
            
            // Bloquear atajos de teclado
            if ((e.ctrlKey || e.metaKey) && ['s', 'p', 'u', 'Shift'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        });

        // Bloquear clic derecho
        document.getElementById('modal-pdf-fullscreen').addEventListener("contextmenu", e => e.preventDefault());

    </script>
@endif

{{-- 🔹 Script para el modal de Comentarios --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Modal de comentarios
    document.querySelectorAll('.btn-accion').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('modal-comentario').classList.remove('hidden');
            document.getElementById('tipo').value = btn.dataset.tipo;
            document.getElementById('estado').value = btn.dataset.estado;
            document.body.classList.add('overflow-hidden');
        });
    });
    
    document.getElementById('cancelar').addEventListener('click', () => {
        document.getElementById('modal-comentario').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    });
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !document.getElementById('modal-comentario').classList.contains('hidden')) {
            document.getElementById('modal-comentario').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });

    // Cerrar modal al hacer clic fuera
    document.getElementById('modal-comentario').addEventListener('click', (e) => {
        if (e.target.id === 'modal-comentario') {
            document.getElementById('modal-comentario').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });
});
</script>

@endsection