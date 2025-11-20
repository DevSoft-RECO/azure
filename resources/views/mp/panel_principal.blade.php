@extends('layouts.layout')
{{-- Mensaje para Nuevas actualizacion en la app --}}
<div id="update-banner" class="bg-sky-600 text-white p-3 text-center sticky top-0 z-50">
        <div class="container mx-auto flex items-center justify-between">
            <span class="font-semibold text-lg">🚀 ¡Nueva Actualización Implementada!</span>
            <p class="ml-4 flex-grow">
                Hemos lanzado una nueva versión con **mejoras de rendimiento** y nuevas funcionalidades.
            </p>
            {{-- Usa el ID para ocultar el banner --}}
            <button onclick="document.getElementById('update-banner').style.display='none'" class="ml-4 text-white hover:text-gray-200">
                &times;
            </button>
        </div>
    </div>
@section('content')


<div class="max-w-7xl mx-auto p-6">

    @php
        $servicios = [
            [
                'ruta' => route('listamp.create'),
                'titulo' => 'Agregar nuevo a Lista MP',
                'descripcion' => 'Agrega a nuevas personas a la base de datos del Ministerio Público.',
                'icono' => 'fas fa-user-times text-cyan-500',
                'imagen' => 'adduser.webm',
                'permiso' => 'Lista MP', // 👈 permiso requerido
            ],
            [
                'ruta' => route('tipo_identidad.index'),
                'titulo' => 'Tipos de Identidad',
                'descripcion' => 'Agrega a nuevas entidad para la creacion de registros del mp',
                'icono' => 'fas fa-user-times text-cyan-500',
                'imagen' => 'identidad.webm',
                'permiso' => 'Lista MP', // 👈 permiso requerido
            ],
            [
                'ruta' => route('reportes.listaMP.index'),
                'titulo' => 'Reportes MP',
                'descripcion' => 'Consulta si la persona puede ser socio o se encuentra en la lista MP ó solicitar exoneración.',
                'icono' => 'fas fa-ban text-teal-400',
                'imagen' => 'informe.webm',
                'permiso' => 'Generar Reportes MP', // 👈 permiso requerido
            ],
            [
                'ruta' => route('solicitudes.index'),
                'titulo' => 'Bandeja de Solicitudes Entrantes',
                'descripcion' => 'Gestiona las solicitudes generadas por Asesores de Créditos y Secretarias.',
                'icono' => 'fas fa-users-cog text-emerald-400',
                'imagen' => 'nuevoms.webm',
                'permiso' => 'ver-boton-bandeja-solicitudes', // 👈 permiso requerido
            ],
            [
                'ruta' => route('solicitudes.autorizadas'),
                'titulo' => 'Solicitudes Autorizadas',
                'descripcion' => 'Gestiona las solicitudes que has autorizado y todo los detalles de la autorización',
                'icono' => 'fas fa-users-cog text-emerald-400',
                'imagen' => 'verificacion.webm',
                'permiso' => 'ver-botones-solicitud-Aut-Rech', // 👈 permiso requerido
            ],
            [
                'ruta' => route('solicitudes.rechazadas'),
                'titulo' => 'Solicitudes Rechazadas',
                'descripcion' => 'Gestiona las solicitudes que se han rechazado y todo los detalles del rechazo',
                'icono' => 'fas fa-users-cog text-emerald-400',
                'imagen' => 'rechazado.webm',
                'permiso' => 'ver-botones-solicitud-Aut-Rech', // 👈 permiso requerido
            ],
            [
                'ruta' => route('consultas-sin-resultados.index'),
                'titulo' => 'Solicitudes sin Resultados',
                'descripcion' => 'Gestiona y verifica las busquedas sin resultados que han generado las secretarias y asesores de crédito.',
                'icono' => 'fas fa-users-cog text-emerald-400',
                'imagen' => 'redaccion.webm',
                'permiso' => 'Solicitudes-sin-resultados', // 👈 permiso requerido
            ],
            [
                'ruta' => route('listaCredito.create'),
                'titulo' => 'Agregar nuevo a Lista Negra Créditos',
                'descripcion' => 'Incorpora personas con historial crediticio restringido o rectifica datos en el lsitado.',
                'icono' => 'fas fa-user-slash text-sky-400',
                'imagen' => 'usercredito.webm',
                'permiso' => 'Lista Credito', // 👈 permiso requerido
            ],
            [
                'ruta' => route('mpCredito.index'),
                'titulo' => 'Reportes Lista MP + Créditos',
                'descripcion' => 'Consulta quiénes no pueden optar a un crédito ó genera un reporte de exoneración.',
                'icono' => 'fas fa-search text-cyan-400',
                'imagen' => 'reportes.webm',
                'permiso' => 'Generar Reportes MPCD', // 👈 permiso requerido
            ],
            [
                'ruta' => route('agencias.index'),
                'titulo' => 'Administrar Agencias',
                'descripcion' => 'Gestiona agencias y parámetros operativos acerca de lo relacionado a agencias.',
                'icono' => 'fas fa-building text-teal-500',
                'imagen' => 'ajustes.webm',
                'permiso' => 'administrar-agencias', // 👈 permiso requerido
            ],
        ];

        // 1. FILTRAR la lista de servicios para asegurar el orden correcto
        $servicios_visibles = collect($servicios)->filter(function ($servicio) {
            return Auth::user()->can($servicio['permiso']);
        })->values(); // Re-indexar para que el índice empiece en 0, 1, 2...
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        
        @foreach ($servicios_visibles as $servicio)
            @php
                // Determina la clase de HOVER: par o impar
                $hoverBgClass = $loop->index % 2 == 0 ? 'hover:bg-azul-marino' : 'hover:bg-verde-cope';

                // Clases para el color de texto en HOVER.
                // Usamos text-white para el hover sobre los fondos oscuros personalizados.
                $hoverTitleColorClass = 'group-hover:text-white';
                $hoverDescriptionColorClass = 'group-hover:text-gray-200';
            @endphp

            <a href="{{ $servicio['ruta'] }}" class="glow-card block text-center group">
                
                {{-- 🚀 CLASES DE HOVER INTERCALADAS APLICADAS AQUÍ --}}
                <div class="card-content p-6 flex flex-col items-center space-y-4 bg-gray-100 dark:bg-[#1b262c] rounded-xl transition-colors {{ $hoverBgClass }}">
                    
                    @php
                        $imagen_path = 'resources/images/servicios/' . $servicio['imagen'];
                        $extension = pathinfo($servicio['imagen'], PATHINFO_EXTENSION);
                        $is_webm = ($extension === 'webm'); 
                    @endphp

                    @if ($is_webm)
                        <video
                            id="video-{{ $loop->index }}" 
                            muted 
                            playsinline 
                            preload="auto" 
                            src="{{ Vite::asset($imagen_path) }}"
                            class="w-20 h-20 rounded-full border border-gray-300 dark:border-gray-600 object-cover video-icon"
                        >
                            Tu navegador no soporta el formato de video WebM.
                        </video>
                    @else
                        <img 
                            src="{{ Vite::asset($imagen_path) }}"
                            alt="{{ $servicio['titulo'] }}"
                            class="w-20 h-20 rounded-full border border-gray-300 dark:border-gray-600 object-cover"
                        >
                    @endif
                    
                    <i class="{{ $servicio['icono'] }} text-3xl transition-transform group-hover:scale-110"></i>

                    {{-- Ajuste de colores de texto: Se mantienen los colores originales, y se cambia a claro solo en HOVER --}}
                    <h3 class="text-lg font-semibold text-azul-marino dark:text-verde-cope {{ $hoverTitleColorClass }} transition">
                        {{ $servicio['titulo'] }}
                    </h3>

                    <p class="text-sm text-gray-600 dark:text-gray-400 {{ $hoverDescriptionColorClass }} leading-relaxed">
                        {{ $servicio['descripcion'] }}
                    </p>
                </div>
            </a>
        @endforeach

    </div>
</div>

<script>
// El script de JavaScript se mantiene igual
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.glow-card');

    cards.forEach(card => {
        const video = card.querySelector('.video-icon');

        if (video) {
            let is_playing = false; 

            card.addEventListener('mouseover', () => {
                if (!is_playing) {
                    video.currentTime = 0; 
                    video.play();
                    is_playing = true;
                }
            });

            card.addEventListener('mouseout', () => {
                if (is_playing) {
                    video.pause();
                    video.currentTime = 0; 
                    is_playing = false;
                }
            });

            video.addEventListener('ended', () => {
                video.pause(); 
                video.currentTime = 0; 
                is_playing = false;
            });
        }
    });
});
</script>

@endsection
<style>
/* Los estilos CSS se mantienen iguales */
/* Propiedad CSS para rotación */
@property --rotate {
    syntax: "<angle>";
    initial-value: 132deg;
    inherits: false;
}

/* Animación de rotación del gradiente */
@keyframes spin {
    0% { --rotate: 0deg; }
    100% { --rotate: 360deg; }
}

/* Estilos base para tarjetas con glow animado */
.glow-card {
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    padding: 2px;
    isolation: isolate;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.glow-card:hover {
    transform: scale(1.03);
    box-shadow: 0 0 25px rgb(1, 69, 218);
}

/* Imagen dentro de la tarjeta */
.glow-card img {
    transition: transform 0.4s ease;
}
.glow-card:hover img {
    transform: scale(1.08);
}

/* Texto dentro de la tarjeta */
.glow-card .card-content {
    position: relative;
    z-index: 2;
}
</style>