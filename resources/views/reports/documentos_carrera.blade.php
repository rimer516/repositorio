<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de documentos por año</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .institution-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 22px;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .report-info {
            font-size: 12px;
            color: #666;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
            color: #333;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="institution-name">Instituto Tecnológico Eterazama</div>
        <h2 class="report-title">{{ strtoupper($titulo) }}</h2>
        <div class="report-info">
            Fecha de generación: {{ $fecha_generacion }}
        </div>
    </div>

    @if($documentos->isEmpty())
        <div style="text-align: center; margin-top: 50px; font-style: italic;">
            No hay documentos registrados para el periodo seleccionado.
        </div>
    @else
        @php 
            $grouped = $documentos->groupBy(function($doc) {
                return $doc->carrera->nombreCarrera ?? 'Sin Carrera';
            });
        @endphp

        @foreach($grouped as $carreraName => $docs)
            <div style="margin-top: 30px;">
                <h3 style="border-bottom: 2px solid #2ecc71; padding-bottom: 5px; color: #16a085;">
                    {{ $carreraName }}
                </h3>
                
                <table>
                    <thead>
                        <tr>
                            <th style="width: 35%;">Título</th>
                            <th style="width: 25%;">Autores</th>
                            <th style="width: 20%;">Modalidad</th>
                            <th style="width: 20%;">Año Defensa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($docs as $doc)
                            <tr>
                                <td style="text-align: left;">{{ $doc->titulo }}</td>
                                <td>
                                    @foreach($doc->autores as $autor)
                                        {{ $autor->nombres }} {{ $autor->apellidos }}<br>
                                    @endforeach
                                    @if($doc->autores->isEmpty())
                                        <i>Sin autores</i>
                                    @endif
                                </td>
                                <td>{{ $doc->modalidad->nombreModalidad ?? 'N/A' }}</td>
                                <td>{{ $doc->anio }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right;">Total {{ $carreraName }}:</td>
                            <td>{{ $docs->count() }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endforeach

        <div class="footer" style="margin-top: 50px; font-size: 18px; color: #2c3e50; border-top: 3px solid #333; padding-top: 10px;">
            TOTAL GENERAL DE DOCUMENTOS: {{ $documentos->count() }}
        </div>
    @endif
</body>
</html>
