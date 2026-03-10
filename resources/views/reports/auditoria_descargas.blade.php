<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }} - {{ $periodo }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 13px;
            color: #222;
            margin: 0;
            padding: 20px;
        }

        /* ── Header ── */
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header h1  { color: #1a5e2f; font-size: 18px; margin: 0 0 4px; text-transform: uppercase; letter-spacing: 1px; }
        .header .sub { font-size: 12px; font-weight: bold; margin: 3px 0; }
        .header .meta { font-size: 10px; color: #555; margin: 2px 0; }

        /* ── Carrera heading: texto verde grande, sin fondo, sin línea arriba ── */
        .carrera-header {
            color: #1a5e2f;
            font-size: 22px;
            font-weight: bold;
            padding: 0 0 6px 0;
            margin-top: 24px;
            margin-bottom: 10px;
        }

        /* ── Data table ── */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 6px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #ccc;
            padding: 7px 6px;
            text-align: left;
            word-wrap: break-word;
        }
        table.data-table th {
            background-color: #ffffff;
            color: #333;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            text-align: center;
        }
        table.data-table td {
            font-size: 13px;
        }
        table.data-table tr:nth-child(even) td { background-color: #f9f9f9; }

        /* Column widths (7 cols, sin Área) */
        .col-user { width: 13%; }
        .col-email { width: 17%; }
        .col-doc  { width: 25%; }
        .col-mod  { width: 12%; }
        .col-aut  { width: 18%; }
        .col-fec  { width: 8%; }
        .col-hor  { width: 7%; }

        /* Grand total */
        .grand-total {
            margin-top: 20px;
            text-align: right;
            font-size: 13px;
            font-weight: bold;
            color: #1a5e2f;
            border-top: 2px solid #1a5e2f;
            padding-top: 8px;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -15px;
            left: 0; right: 0;
            height: 28px;
            text-align: center;
            font-size: 8px;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Instituto Tecnológico Eterazama</h1>
        <p class="sub">{{ $titulo }}</p>
        <p class="meta">{{ $periodo }} &nbsp;|&nbsp; Generado: {{ $fecha_generacion }}</p>
    </div>

    @if(empty($logsPorCarrera))
        <p style="text-align:center; color:#888; margin-top:40px; font-size:12px;">
            No se encontraron registros de descargas para el periodo: {{ $periodo }}.
        </p>
    @else
        @foreach($logsPorCarrera as $carrera => $registros)

            <div class="carrera-header">
                {{ $carrera }} &nbsp;<span style="font-size:15px; font-weight:normal;">({{ count($registros) }})</span>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th class="col-user">Usuario</th>
                        <th class="col-email">Email</th>
                        <th class="col-doc">Documento</th>
                        <th class="col-mod">Modalidad</th>
                        <th class="col-aut">Autores</th>
                        <th class="col-fec">Fecha</th>
                        <th class="col-hor">Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registros as $log)
                        <tr>
                            <td>{{ $log['usuario'] ?? '—' }}</td>
                            <td>{{ $log['email'] ?? '—' }}</td>
                            <td>{{ $log['documento'] ?? '—' }}</td>
                            <td>{{ $log['modalidad'] ?? '—' }}</td>
                            <td>{{ $log['autores'] ?? '—' }}</td>
                            <td>{{ $log['fecha'] ?? '—' }}</td>
                            <td>{{ $log['hora'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endforeach

        <div class="grand-total">
            Total general de descargas registradas: {{ $total_descargas }}
        </div>
    @endif

    <div class="footer">
        © {{ date('Y') }} Repositorio Institucional — Documento de auditoría interna generado automáticamente.
    </div>

</body>
</html>
