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
            margin-bottom: 15px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .header-logo {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo-img {
            max-height: 60px;
            width: auto;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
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

        .header-info {
            text-align: right;
        }

        .header-info h2 {
            color: var(--primary-color);
            margin: 0 0 5px 0;
            font-size: 12pt;
            text-transform: uppercase;
            font-weight: 700;
        }

        .header-info p {
            margin: 0;
            font-size: 9pt;
            color: var(--dark-gray);
        }

        .header-main-info {
            background-color: var(--light-gray);
            border-radius: var(--border-radius);
            padding: 8px 12px;
            margin-bottom: 8px;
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
            padding: 8px 12px;
        }

        .header-bottom b {
            color: var(--primary-color);
        }

        /* ---------- CONTENIDO PRINCIPAL ---------- */
        main {
            min-height: 60vh;
        }

        .result-section {
            border: 1px solid var(--medium-gray);
            border-radius: var(--border-radius);
            padding: 12px 15px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th, td {
            text-align: left;
            padding: 8px 10px;
            border-bottom: 1px solid var(--medium-gray);
            font-size: 9.5pt;
        }

        th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 9.5pt;
            padding: 10px;
        }

        tbody tr:hover {
            background-color: rgba(1, 61, 123, 0.05);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .no-result {
            text-align: center;
            margin: 30px auto;
            color: var(--dark-gray);
            font-weight: 500;
            font-size: 11pt;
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

        /* Utilidades */
        .text-center {
            text-align: center;
        }
        
        .mb-10 {
            margin-bottom: 10px;
        }
        
        .mt-10 {
            margin-top: 10px;
        }
    </style>
</head>

<body>
<header>
    <!-- Logo centrado en la parte superior -->
    <div class="header-logo">
        <img src="{{ public_path('assets/recursosreporte/logoyk.svg') }}" alt="Logo Cooperativa Yaman Kutx" class="logo-img">
    </div>

    <!-- Nombre de la cooperativa centrado -->
    <div class="logo text-center">
        <h1>COPERATIVA YAMAN KUTX R.L.</h1>
        
    </div>
        <div class="textlogo text-center">
        <h1>VALIDACIÓN DE LISTA NEGRA</h1>
        <br>
    </div>

    {{-- <div class="header-top">
        <div class="header-info">
            <h2>{{ $titulo }}</h2>
            <p>Fecha de emisión: {{ $fecha_consulta }}</p>
        </div>
    </div> --}}

    <div class="header-main-info">
        <b>Nombre Consultado:</b> {{ $nombre_consultado }}
    </div>

    <div class="header-bottom">
        <div>
            <b>Usuario Consultor:</b> {{ $nombre_usuario }}<br>
            <b>Tipo de Usuario:</b> {{ $tipo_usuario }}<br>
            <b>Agencia:</b> {{ $agencia_usuario }}
        </div>
        <div>
            <b>Documento consultado:</b> {{ $tipo_identificacion}}<br>
            <b>Hora:</b> {{ $hora_consulta }}
        </div>
    </div>
</header>

<main>
    <section class="result-section">

        <div class="header-top">
            <div class="header-info">
                <h2>{{ $titulo }}</h2>
                <p>Fecha de emisión: {{ $fecha_consulta }}</p>
            </div>
        </div>
        @if($hay_resultados && $coincidencias->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>CUI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coincidencias as $persona)
                        <tr>
                            <td>{{ $persona->nombre ?? '-' }}</td>
                            <td>{{ $persona->cui ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-result">
                {{ $mensaje_extra ?? 'No se encontraron registros para la persona buscada.' }}
            </div>
        @endif
    </section>
</main>

<footer>
    <div class="footer-content">
        <div>
            <b>Documento Autenticado</b>
            <p>Este reporte es válido y emitido por el sistema oficial de consultas de la Cooperativa Yaman Kutx R.L.</p>
        </div>
        <div>
            <b>Área de Informática</b>
            <ul>
                <li>Corporativo Central</li>
                <li>Sistema de Generación de Reportes</li>
            </ul>
        </div>
    </div>

    <div class="bottom-text">
        Certificado de reporte para validar si la persona se encuentra en la lista del Ministerio Público.
    </div>
</footer>

</body>
</html>