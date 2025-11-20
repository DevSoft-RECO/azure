<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <style>
        :root {
            --primary-color: #013d7b;
            --secondary-color: #05b622;
            --danger-color: #dc2626;
            --warning-color: #d97706;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --dark-gray: #495057;
            --font-color: #222;
            --border-radius: 8px;
        }

        @page {
            size: Letter;
            margin: 1.5cm 1cm 1cm 1cm;
            @bottom-left {
                content: "COOPERATIVA YAMAN KUTX R.L.";
                font-size: 7pt;
                color: var(--dark-gray);
            }
            @bottom-right {
                content: "Página " counter(page) " de " counter(pages);
                font-size: 7pt;
                color: var(--dark-gray);
            }
        }

        body {
            font-family: sans-serif;
            font-size: 10pt;
            color: var(--font-color);
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }

        header { margin-bottom: 12px; border-bottom: 2px solid var(--primary-color); padding-bottom: 8px; }
        .header-logo { text-align: center; margin-bottom: 6px; }
        .logo-img { max-height: 50px; width: auto; }
        .logo h1 { margin: 0; font-size: 12pt; font-weight: 700; color: var(--primary-color); text-align: center; }
        .textlogo h1 { margin: 0; font-size: 12pt; font-weight: 700; color: var(--secondary-color); text-align: center; }
        .header-main-info { background-color: var(--light-gray); border-radius: var(--border-radius); padding: 6px 10px; margin-bottom: 6px; border-left: 4px solid var(--primary-color); font-size: 9pt; }
        .header-main-info b { color: var(--primary-color); }
        .header-bottom { display: flex; justify-content: space-between; font-size: 8pt; background-color: var(--medium-gray); border-radius: var(--border-radius); padding: 6px 10px; }
        .header-bottom b { color: var(--primary-color); }

        main { min-height: 50vh; }
        .result-section { margin-bottom: 12px; }
        .section-title { background-color: var(--primary-color); color: white; padding: 6px 10px; border-radius: var(--border-radius) var(--border-radius) 0 0; font-weight: 600; font-size: 10pt; margin-bottom: 0; }
        .result-content { border: 1px solid var(--medium-gray); border-top: none; border-radius: 0 0 var(--border-radius) var(--border-radius); padding: 8px; background-color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        th, td { text-align: left; padding: 6px 7px; border-bottom: 1px solid var(--medium-gray); font-size: 8.5pt; }
        th { background-color: var(--primary-color); color: white; font-weight: 600; text-transform: uppercase; font-size: 8.5pt; }
        tbody tr:last-child td { border-bottom: none; }
        .no-data { text-align: center; padding: 12px; color: var(--dark-gray); font-style: italic; font-size: 8.5pt; }

        .validation-status { padding: 5px 8px; border-radius: var(--border-radius); font-weight: 600; margin-bottom: 8px; text-align: center; font-size: 9pt; }
        .status-positive { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .status-negative { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .status-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .status-info { background-color: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }

        /* 🔹 ESTILOS SIMPLIFICADOS PARA AUTORIZACIÓN */
        .authorization-section { margin-bottom: 10px; }
        .authorization-header { background-color: #92400e; color: white; padding: 6px 10px; border-radius: var(--border-radius) var(--border-radius) 0 0; font-weight: 600; font-size: 9.5pt; }
        .authorization-content { border: 1px solid var(--medium-gray); border-top: none; border-radius: 0 0 var(--border-radius) var(--border-radius); padding: 8px 10px; background-color: #fffbeb; font-size: 9pt; }
        .authorization-field { margin-bottom: 6px; }
        .authorization-label { font-weight: 600; color: var(--primary-color); font-size: 8.5pt; display: inline; }
        .authorization-text { display: inline; font-size: 8.5pt; }
        .authorization-destinatario { background-color: #dbeafe; border: 1px solid #bfdbfe; border-radius: 4px; padding: 4px 8px; font-weight: 600; color: #1e40af; font-size: 8.5pt; margin-bottom: 6px; display: inline-block; }

        footer { position: fixed; bottom: 0; left: 0; right: 0; width: calc(100% - 2cm); margin: 0 1cm; padding: 6px 0; font-size: 7pt; color: var(--dark-gray); border-top: 1px solid var(--medium-gray); background-color: white; }
        .footer-content { display: flex; justify-content: space-between; margin-bottom: 2px; }
        .footer-content div { width: 48%; }
        footer b { color: var(--primary-color); font-size: 7.5pt; }
        footer .bottom-text { text-align: center; font-size: 6.5pt; margin-top: 2px; padding-top: 2px; border-top: 1px solid var(--medium-gray); }
    </style>
</head>

<body>
<header>
    <div class="header-logo">
        <img src="{{ public_path('assets/recursosreporte/logoyk.svg') }}" alt="Logo Cooperativa Yaman Kutx" class="logo-img">
    </div>
    <div class="logo text-center"><h1>COOPERATIVA YAMAN KUTX R.L.</h1></div>
    <div class="textlogo text-center"><h1>VALIDACIÓN DE LISTA NEGRA</h1></div>

    <div class="header-main-info">
        <b>Consulta Realizada:</b> {{ $nombre_consultado }}
        @if(isset($documento) && $documento) 
            | <b>CUI/DPI Consultado/Validado:</b> {{ $documento }}
        @endif
    </div>

    <div class="header-bottom">
        <div>
            <b>Usuario:</b> {{ $usuario['name'] ?? 'N/A' }} |
            <b>Tipo:</b> {{ $usuario['role'] ?? 'N/A' }} |
            <b>Agencia:</b> {{ $usuario['agency'] ?? 'N/A' }}
        </div>
        <div>
            <b>Fecha y Hora:</b> {{ $fecha_consulta }}
        </div>
    </div>
</header>

<main>
    {{-- 🔹 Estado de Validación --}}
    {{-- <div class="validation-status {{ $estado_final == 'APTO' ? 'status-positive' : 'status-negative' }}">
        <strong>ESTADO FINAL DE VALIDACIÓN: {{ $estado_final }}</strong>
        @if($estado_final == 'NO APTO')
            <br><small>Este reporte requiere autorización para proceder</small>
        @endif
    </div> --}}

    {{-- 🔹 Mensaje de validación general --}}
    @if($mensaje_extra)
        <div class="validation-status status-info">
            {{ $mensaje_extra }}
        </div>
    @endif

    {{-- 🔹 SECCIÓN SIMPLIFICADA: AUTORIZACIÓN Y OBSERVACIONES --}}
    @if($requiere_autorizacion && $forzar_excepcion)
        <section class="authorization-section">
            <div class="authorization-header">
                Comentarios para autorizacion:
            </div>
            <div class="authorization-content">
                {{-- Información de destinatario --}}
                {{-- <div style="margin-bottom: 8px;">
                    <div class="authorization-destinatario">
                        @if($destinatario == 'cumplimiento')
                            DESTINO: CUMPLIMIENTO
                        @elseif($destinatario == 'gerencia')
                            DESTINO: JEFE DE AGENCIA
                        @else
                            DESTINO: AMBOS
                        @endif
                    </div>
                </div> --}}

                {{-- Observaciones en línea --}}
                @if(($destinatario == 'cumplimiento' || $destinatario == 'ambos') && !empty($observacion_cumplimiento))
                <div class="authorization-field">
                    <span class="authorization-label">Lista MP:</span>
                    <span class="authorization-text"> {{ $observacion_cumplimiento }}</span>
                </div>
                @endif

                @if(($destinatario == 'gerencia' || $destinatario == 'ambos') && !empty($observacion_gerencia))
                <div class="authorization-field">
                    <span class="authorization-label">lista Crédito:</span>
                    <span class="authorization-text"> {{ $observacion_gerencia }}</span>
                </div>
                @endif


            </div>
        </section>
    @elseif($requiere_autorizacion)
        <section class="authorization-section">
            <div class="authorization-header">
                REQUIERE AUTORIZACIÓN
            </div>
            <div class="authorization-content">
                <div style="padding: 6px; background-color: #fee2e2; border-radius: 4px; text-align: center; font-size: 9pt;">
                    <strong>⚠️ COINCIDENCIAS DETECTADAS - REQUIERE AUTORIZACIÓN</strong>
                </div>
            </div>
        </section>
    @endif

    {{-- 🔹 Tabla MP --}}
    <section class="result-section">
        <div class="section-title">LISTA MP - MINISTERIO PÚBLICO ({{ $registrosMP->count() }} Coincidencias)</div>
        <div class="result-content">
            @if($registrosMP->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>CUI (MP)</th>
                            <th>Pasaporte</th>
                            <th>NIT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrosMP as $registro)
                            <tr>
                                <td>{{ $registro['nombre'] ?? 'N/A' }}</td>
                                <td>{{ $registro['documento'] ?? $registro['cui'] ?? '-' }}</td>
                                <td>{{ $registro['pasaporte'] ?? '-' }}</td>
                                <td>{{ $registro['nit'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">No se encontraron registros en la Lista MP.</div>
            @endif
        </div>
    </section>

    {{-- 🔹 Tabla Créditos --}}
    <section class="result-section">
        <div class="section-title">LISTA NEGRA DE CRÉDITOS ({{ $registrosCreditos->count() }} Coincidencias)</div>
        <div class="result-content">
            @if($registrosCreditos->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>DPI (Créditos)</th>
                            <th>Motivo</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrosCreditos as $registro)
                            <tr>
                                <td>{{ $registro['nombre'] ?? 'N/A' }}</td>
                                <td>{{ $registro['documento'] ?? $registro['dpi'] ?? '-' }}</td>
                                <td>{{ $registro['motivo'] ?? 'N/A' }}</td>
                                <td>{{ $registro['descripcion'] ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">No se encontraron registros en la Lista Negra de Créditos.</div>
            @endif
        </div>
    </section>
</main>

<footer>
    <div class="footer-content">
        <div>
            <b>Documento Autenticado</b>
            <p>Sistema oficial de consultas - Cooperativa Yaman Kutx R.L.</p>
        </div>
        <div>
            <b>Área de Informática</b>
            <p>Corporativo Central - Sistema de Generación de Reportes</p>
        </div>
    </div>
    <div class="bottom-text">
        Reporte generado automáticamente - {{ $fecha_consulta }}  | <strong>SISTEMA MP Y CRÉDITOS</strong>
    </div>
</footer>
</body>
</html>