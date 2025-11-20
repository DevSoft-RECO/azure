@extends('layouts.layout')

@section('content')
<div class="p-8 bg-white dark:bg-[#0f172a] text-gray-800 dark:text-gray-100 rounded-2xl shadow-lg max-w-6xl mx-auto">

    {{-- 🔹 Encabezado --}}
    <div class="flex items-center justify-between mb-8 border-b pb-3 dark:border-gray-700">
        <a href="{{ route('solicitudes.index') }}"
            class="inline-block px-4 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg shadow hover:bg-gray-400 dark:hover:bg-gray-600 transition">
            🔙 Cancelar / Regresar
        </a>

        <h1 class="text-3xl font-bold text-[#013d7b] dark:text-[#5aba03]">
            Detalle de Solicitud Lista MP o MP + Créditos #{{ $solicitud->id }}
        </h1>

        <span class="px-3 py-1 text-sm font-semibold rounded-full 
            @if($solicitud->autorizacion_completa) bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
            @elseif($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
            @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
            {{ ucfirst($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado' ? 'rechazada' : ($solicitud->autorizacion_completa ? 'autorizada' : 'pendiente')) }}
        </span>
    </div>

    {{-- 🔹 Información general --}}
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <div class="space-y-3">
            <p><strong>Usuario que generó:</strong> {{ $solicitud->usuario->nombre ?? '---' }}</p>
            <p><strong>Agencia Solicitante:</strong> {{ $solicitud->usuario->agencia->nombre ?? '---' }}</p>
            <p><strong>Destinatario:</strong>
                <span class="capitalize text-[#013d7b] dark:text-[#5aba03] font-medium">
                    {{ $solicitud->destinatario ?? '---' }}
                </span>
            </p>
        </div>

        <div class="space-y-3">
            <p><strong>Estado Cumplimiento:</strong>
                <span class="@if($solicitud->estado_cumplimiento == 'autorizado') text-green-600 
                            @elseif($solicitud->estado_cumplimiento == 'rechazado') text-red-600 
                            @else text-yellow-600 @endif font-semibold">
                    {{ ucfirst($solicitud->estado_cumplimiento ?? 'pendiente') }}
                </span>
            </p>
            <p><strong>Estado Jefe de Agencia:</strong>
                <span class="@if($solicitud->estado_gerencia == 'autorizado') text-green-600 
                            @elseif($solicitud->estado_gerencia == 'rechazado') text-red-600 
                            @else text-yellow-600 @endif font-semibold">
                    {{ ucfirst($solicitud->estado_gerencia ?? 'pendiente') }}
                </span>
            </p>
        </div>
    </div>

    {{-- 🔹 Observaciones y comentarios --}}
    <div class="grid md:grid-cols-2 gap-6 mb-10">
        {{-- Cumplimiento --}}
        @can('actualizar-solicitudes-cumplimiento')
            @if($solicitud->observacion_cumplimiento || $solicitud->mensaje_autorizacionC || $solicitud->mensaje_rechazadoC)
                <div class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold mb-2 text-[#013d7b] dark:text-[#5aba03]">
                        🧩 Cumplimiento
                    </h3>
                    @if($solicitud->observacion_cumplimiento)
                        <p class="text-sm mb-2"><strong>Justificación:</strong> {{ $solicitud->observacion_cumplimiento }}</p>
                    @endif
                    @if($solicitud->mensaje_autorizacionC)
                        <p class="text-sm mb-2 text-green-600 dark:text-green-400"><strong>Comentario Autorización:</strong> {{ $solicitud->mensaje_autorizacionC }}</p>
                    @endif
                    @if($solicitud->mensaje_rechazadoC)
                        <p class="text-sm text-red-600 dark:text-red-400"><strong>Comentario Rechazo:</strong> {{ $solicitud->mensaje_rechazadoC }}</p>
                    @endif
                </div>
            @endif
        @endcan

        {{-- Gerencia --}}
        @can('actualizar-solicitudes-agencia')
            @if($solicitud->observacion_gerencia || $solicitud->mensaje_autorizacionJ || $solicitud->mensaje_rechazadoJ)
                <div class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold mb-2 text-[#013d7b] dark:text-[#5aba03]">
                        🏢 Jefe de Agencia
                    </h3>
                    @if($solicitud->observacion_gerencia)
                        <p class="text-sm mb-2"><strong>Justifiación:</strong> {{ $solicitud->observacion_gerencia }}</p>
                    @endif
                    @if($solicitud->mensaje_autorizacionJ)
                        <p class="text-sm mb-2 text-green-600 dark:text-green-400"><strong>Comentario Autorización:</strong> {{ $solicitud->mensaje_autorizacionJ }}</p>
                    @endif
                    @if($solicitud->mensaje_rechazadoJ)
                        <p class="text-sm text-red-600 dark:text-red-400"><strong>Comentario Rechazo:</strong> {{ $solicitud->mensaje_rechazadoJ }}</p>
                    @endif
                </div>
            @endif
        @endcan
    </div>

    {{-- 🔹 Botones con modal --}}
    <div class="flex flex-wrap gap-3">
        @can('actualizar-solicitudes-cumplimiento')
            @if(!$solicitud->estado_cumplimiento || $solicitud->estado_cumplimiento === 'pendiente')
                <button data-tipo="cumplimiento" data-estado="autorizado" class="btn-accion px-4 py-2 bg-[#5aba03] hover:bg-[#4aa002] text-white rounded-lg text-sm shadow-md transition">
                    ✅ Autorizar (Cumplimiento)
                </button>
                <button data-tipo="cumplimiento" data-estado="rechazado" class="btn-accion px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm shadow-md transition">
                    ❌ Rechazar (Cumplimiento)
                </button>
            @endif
        @endcan

        @can('actualizar-solicitudes-agencia')
            @if(!$solicitud->estado_gerencia || $solicitud->estado_gerencia === 'pendiente')
                <button data-tipo="gerencia" data-estado="autorizado" class="btn-accion px-4 py-2 bg-[#5aba03] hover:bg-[#4aa002] text-white rounded-lg text-sm shadow-md transition">
                    ✅ Autorizar (Jefe de Agencia)
                </button>
                <button data-tipo="gerencia" data-estado="rechazado" class="btn-accion px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm shadow-md transition">
                    ❌ Rechazar (Jefe de Agencia)
                </button>
            @endif
        @endcan
    </div>

    {{-- 🔹 Modal --}}
    {{-- 🔹 Modal --}}
{{-- 🔹 Modal centrado correctamente --}}
<div id="modal-comentario"
    class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">

    <div
        class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md shadow-2xl transform transition-all scale-100">
        <h2 class="text-xl font-semibold mb-4 text-[#013d7b] dark:text-[#5aba03] text-center">
            Agregar comentario
        </h2>

        <form id="form-comentario" method="POST" action="{{ route('solicitudes.actualizar', $solicitud) }}">
            @csrf @method('PUT')
            <input type="hidden" name="tipo" id="tipo">
            <input type="hidden" name="estado" id="estado">

            <textarea name="comentario" id="comentario" rows="4"
                class="w-full p-3 rounded-lg border dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-2 focus:ring-[#013d7b] dark:focus:ring-[#5aba03] outline-none resize-none"
                placeholder="Escribe tu comentario..."></textarea>

            <div class="mt-5 flex justify-end gap-3">
                <button type="button" id="cancelar"
                    class="px-4 py-2 bg-gray-400 hover:bg-gray-500 text-white rounded-lg transition">
                    Cancelar
                </button>
                <button type="submit"
                    class="px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] dark:bg-[#5aba03] dark:hover:bg-[#4aa002] text-white rounded-lg transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>


    {{-- 🔹 PDF y estado final --}}
    @if($solicitud->autorizacion_completa)
        @can('descargar-solicitudes-pdf')
            <div class="mt-8 p-4 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-lg border border-green-200 dark:border-green-800">
                ✅ Solicitud completamente autorizada.  
                <a href="{{ route('solicitudes.descargar', $solicitud) }}" 
                   class="px-4 py-2 bg-[#013d7b] hover:bg-[#012a52] text-white rounded-lg text-sm shadow-md transition font-medium">
                    ⬇️ Descargar PDF Final
                </a>
            </div>
        @endcan
    @elseif($solicitud->estado_cumplimiento === 'rechazado' || $solicitud->estado_gerencia === 'rechazado')
        <div class="mt-8 p-4 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 rounded-lg border border-red-200 dark:border-red-800">
            ❌ Solicitud rechazada por una de las áreas.
        </div>
    @endif

    {{-- PDF visualización --}}
@if($solicitud->pdf_path)
    <div class="mt-8 select-none">
        <h2 class="text-xl font-semibold mb-3 text-[#013d7b] dark:text-[#5aba03]">
            📄 Solicitud Generada (Solo visualización)
        </h2>

        {{-- Contenedor centrado del visor PDF --}}
        <div class="flex justify-center">
            <div id="pdf-viewer"
                 class="border dark:border-gray-700 rounded-lg shadow-sm bg-gray-100 dark:bg-gray-800 p-4 flex justify-center items-center"
                 style="max-height: 100%; overflow: auto; cursor: default;">
                <canvas id="pdf-canvas" class="bg-white rounded-md shadow"></canvas>
            </div>
        </div>
    </div>
    @endif
{{-- 🔹 Script para el modal --}}
<script>
document.querySelectorAll('.btn-accion').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('modal-comentario').classList.remove('hidden');
        document.getElementById('tipo').value = btn.dataset.tipo;
        document.getElementById('estado').value = btn.dataset.estado;
    });
});
document.getElementById('cancelar').addEventListener('click', () => {
    document.getElementById('modal-comentario').classList.add('hidden');
});
</script>


    {{-- Cargar PDF.js --}}
    <script type="module" src="https://mozilla.github.io/pdf.js/build/pdf.mjs"></script>

    <script type="module">
        import * as pdfjsLib from "https://mozilla.github.io/pdf.js/build/pdf.mjs";

        // Configurar el worker
        pdfjsLib.GlobalWorkerOptions.workerSrc = "https://mozilla.github.io/pdf.js/build/pdf.worker.mjs";

        // Ruta del PDF
        const pdfUrl = "{{ asset($solicitud->pdf_path) }}";

        const canvas = document.getElementById("pdf-canvas");
        const container = document.getElementById("pdf-viewer");
        const context = canvas.getContext("2d");

        // Bloquear clic derecho dentro del visor
        container.addEventListener("contextmenu", e => e.preventDefault());

        // Cargar el PDF (una sola página)
        pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
            console.log("PDF cargado");

            pdf.getPage(1).then(page => {
                const scale = 1.6; // Escala original
                const viewport = page.getViewport({ scale });

                canvas.height = viewport.height;
                canvas.width = viewport.width;

                // Renderizar la página
                const renderContext = {
                    canvasContext: context,
                    viewport: viewport
                };

                page.render(renderContext).promise.then(() => {
                    console.log("Página renderizada correctamente");
                });
            });
        }).catch(err => {
            console.error("Error cargando PDF:", err);
            container.innerHTML = `<p class="text-red-500 text-center">Error al cargar el documento PDF.</p>`;
        });
    </script>

    {{-- Bloquear combinaciones de teclado (Ctrl+S, Ctrl+P, Ctrl+U, etc.) --}}
    <script>
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && ['s', 'p', 'u', 'Shift'].includes(e.key.toLowerCase())) {
                e.preventDefault();
            }
        });
    </script>


@endsection
