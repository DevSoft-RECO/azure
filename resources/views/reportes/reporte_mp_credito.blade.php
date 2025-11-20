<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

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
            margin: 1.5cm 1.5cm 1.2cm 1.5cm;
            
            @bottom-left {
                content: "COOPERATIVA YAMAN KUTX R.L.";
                font-size: 8pt;
                color: var(--dark-gray);
            }
            
            @bottom-right {
                content: "Página " counter(page) " de " counter(pages);
                font-size: 8pt;
                color: var(--dark-gray);
            }
        }

        body {
            font-family: 'Montserrat', sans-serif;
            font-size: 10.5pt;
            color: var(--font-color);
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        /* ---------- ENCABEZADO ---------- */
        header {
            margin-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 15px;
        }

        .header-logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo-img {
            max-height: 60px;
            width: auto;
        }

        .logo h1 {
            margin: 0;
            font-size: 14pt;
            font-weight: 700;
            color: var(--primary-color);
            text-align: center;
        }

        .textlogo h1 {
            margin: 0;
            font-size: 14pt;
            font-weight: 700;
            color: var(--secondary-color);
            text-align: center;
        }

        .header-main-info {
            background-color: var(--light-gray);
            border-radius: var(--border-radius);
            padding: 10px 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-color);
        }

        .header-main-info b {
            color: var(--primary-color);
        }

        .header-bottom {
            display: flex;
            justify-content: space-between;
            font-size: 9pt;
            background-color: var(--medium-gray);
            border-radius: var(--border-radius);
            padding: 10px 15px;
        }

        .header-bottom b {
            color: var(--primary-color);
        }

        /* ---------- CONTENIDO PRINCIPAL ---------- */
        main {
            min-height: 60vh;
        }

        .result-section {
            margin-bottom: 20px;
        }

        .section-title {
            background-color: var(--primary-color);
            color: white;
            padding: 10px 15px;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            font-weight: 600;
            font-size: 11pt;
            margin-bottom: 0;
        }

        .result-content {
            border: 1px solid var(--medium-gray);
            border-top: none;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            padding: 15px;
            background-color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            text-align: left;
            padding: 10px 12px;
            border-bottom: 1px solid var(--medium-gray);
            font-size: 9.5pt;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 9.5pt;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: var(--dark-gray);
            font-style: italic;
        }

        .validation-status {
            padding: 8px 12px;
            border-radius: var(--border-radius);
            font-weight: 600;
            margin-bottom: 15px;
            text-align: center;
        }

        .status-positive {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .status-negative {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .status-warning {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .status-info {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        /* ---------- PIE DE PÁGINA ---------- */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: white;
            border-top: 1px solid var(--medium-gray);
            padding: 10px 15px;
            font-size: 8.5pt;
            color: var(--dark-gray);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .footer-content div {
            width: 48%;
        }

        footer b {
            color: var(--primary-color);
            font-size: 9pt;
        }

        footer p, footer ul {
            margin: 0;
            padding: 0;
        }

        footer ul {
            list-style: none;
        }

        footer .bottom-text {
            text-align: center;
            font-size: 8pt;
            color: var(--dark-gray);
            margin-top: 5px;
            padding-top: 5px;
            border-top: 1px solid var(--medium-gray);
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>
<header>
    <div class="header-logo">
        <img src="{{ public_path('assets/recursosreporte/logoyk.svg') }}" alt="Logo Cooperativa Yaman Kutx" class="logo-img">
    </div>

    <div class="logo text-center">
        <h1>COOPERATIVA YAMAN KUTX R.L.</h1>
    </div>
    
    <div class="textlogo text-center">
        <h1>VALIDACIÓN DE LISTA NEGRA</h1>
    </div>

    <div class="header-main-info">
        <b>Consulta Realizada:</b> {{ $nombre_consultado }}
        @if(isset($dpi_consultado) && $dpi_consultado)
            | <b>DPI Validado:</b> {{ $dpi_consultado }}
        @elseif(isset($cui_consultado) && $cui_consultado)
            | <b>CUI Validado:</b> {{ $cui_consultado }}
        @endif
    </div>

    <div class="header-bottom">
        <div>
            <b>Usuario:</b> {{ $nombre_usuario }} | 
            <b>Tipo:</b> {{ $tipo_usuario }} | 
            <b>Agencia:</b> {{ $agencia_usuario }}
        </div>
        <div>
            <b>Fecha:</b> {{ $fecha_consulta }} | 
            <b>Hora:</b> {{ $hora_consulta }}
        </div>
    </div>
</header>

<main>
    <!-- Resumen de Validación -->
    @if($mensaje_extra)
        <div class="validation-status 
            @if(str_contains($mensaje_extra, '✅')) status-positive
            @elseif(str_contains($mensaje_extra, '❌')) status-negative
            @elseif(str_contains($mensaje_extra, '⚠️')) status-warning
            @else status-info
            @endif">
            {{ $mensaje_extra }}
        </div>
    @endif

    <!-- Lista MP -->
    <section class="result-section">
        <div class="section-title">LISTA MP - MINISTERIO PÚBLICO</div>
        <div class="result-content">
            @if($registro_mp)
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>CUI/DPI</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $registro_mp->nombre ?? 'N/A' }}</td>
                            <td>{{ $registro_mp->cui ?? 'N/A' }}</td>
                            <td><strong style="color: var(--danger-color);">REGISTRADO</strong></td>
                        </tr>
                    </tbody>
                </table>
            @elseif($coincidencias->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>CUI/DPI</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coincidencias as $persona)
                        <tr>
                            <td>{{ $persona->nombre ?? '-' }}</td>
                            <td>{{ $persona->cui ?? '-' }}</td>
                            <td>
                                @if(isset($dpi_consultado) || isset($cui_consultado))
                                    <strong style="color: var(--warning-color);">COINCIDENCIA POR NOMBRE</strong>
                                @else
                                    <strong style="color: var(--warning-color);">COINCIDENCIA</strong>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if(isset($dpi_consultado) || isset($cui_consultado))
                <div style="margin-top: 10px; padding: 8px; background-color: #fef3c7; border-radius: 4px; font-size: 9pt;">
                    <strong>Nota:</strong> No se encontró coincidencia exacta con el documento validado, pero se muestran coincidencias por nombre.
                </div>
                @endif
            @else
                <div class="no-data">
                    No se encontraron registros en la Lista MP
                </div>
            @endif
        </div>
    </section>

    <!-- Lista de Créditos (solo para reporte combinado) -->
    @if(isset($registro_credito))
    <section class="result-section">
        <div class="section-title">LISTA NEGRA DE CRÉDITOS</div>
        <div class="result-content">
            @if($registro_credito)
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>DPI</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $registro_credito->nombre ?? 'N/A' }}</td>
                            <td>{{ $registro_credito->dpi ?? 'N/A' }}</td>
                            <td><strong style="color: var(--danger-color);">REGISTRADO</strong></td>
                        </tr>
                    </tbody>
                </table>
            @else
                <div class="no-data">
                    No se encontraron registros en la Lista Negra de Créditos
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- Resumen Ejecutivo -->
    <section class="result-section">
        <div class="section-title">RESUMEN EJECUTIVO</div>
        <div class="result-content">
            <table>
                <thead>
                    <tr>
                        <th>Lista</th>
                        <th>Estado</th>
                        <th>Recomendación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Lista MP</strong></td>
                        <td>
                            @if($registro_mp)
                                <strong style="color: var(--danger-color);">REGISTRADO</strong>
                            @elseif($coincidencias->count() > 0)
                                <strong style="color: var(--warning-color);">COINCIDENCIAS POR NOMBRE</strong>
                            @else
                                <strong style="color: var(--secondary-color);">NO REGISTRADO</strong>
                            @endif
                        </td>
                        <td>
                            @if($registro_mp)
                                <strong style="color: var(--danger-color);">NO PROCEDER</strong>
                            @elseif($coincidencias->count() > 0)
                                <strong style="color: var(--warning-color);">VALIDAR IDENTIDAD</strong>
                            @else
                                <strong style="color: var(--secondary-color);">PROCEDER</strong>
                            @endif
                        </td>
                    </tr>
                    @if(isset($registro_credito))
                    <tr>
                        <td><strong>Lista Créditos</strong></td>
                        <td>
                            @if($registro_credito)
                                <strong style="color: var(--danger-color);">REGISTRADO</strong>
                            @else
                                <strong style="color: var(--secondary-color);">NO REGISTRADO</strong>
                            @endif
                        </td>
                        <td>
                            @if($registro_credito)
                                <strong style="color: var(--danger-color);">EVITAR CRÉDITO</strong>
                            @else
                                <strong style="color: var(--secondary-color);">PROCEDER</strong>
                            @endif
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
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
        Reporte generado automáticamente - {{ $fecha_consulta }} {{ $hora_consulta }}
    </div>
</footer>
</body>
</html>