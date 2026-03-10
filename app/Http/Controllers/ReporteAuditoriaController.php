<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ReporteAuditoriaController extends Controller
{
    /**
     * Generate a PDF report from the audit logs.
     */
    public function generateReport(Request $request)
    {
        // Only administrators can generate this report
        $user = Auth::user();
        if (!$user || !$user->rol || strtolower($user->rol->nombreRol) !== 'administrador') {
            abort(403, 'Acceso no autorizado.');
        }

        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;
        $anio = $request->anio;
        
        $logFile = storage_path('logs/audit_descargas.json');
        
        $logs = [];
        if (file_exists($logFile)) {
            $content = file_get_contents($logFile);
            $logs = json_decode($content, true) ?: [];
        }

        $tituloReporte = "REPORTE DE DOCUMENTOS DESCARGADOS";
        $periodo = "";

        if ($fechaInicio && $fechaFin) {
            // Filter by date range
            $start = strtotime($fechaInicio . ' 00:00:00');
            $end = strtotime($fechaFin . ' 23:59:59');
            $filteredLogs = array_values(array_filter($logs, function($log) use ($start, $end) {
                $ts = $log['timestamp'] ?? 0;
                return $ts >= $start && $ts <= $end;
            }));
            $periodo = date('d/m/Y', $start) . " - " . date('d/m/Y', $end);
            $tituloReporte .= " (POR RANGO)";
        } else {
            // Default to year filter if set, otherwise current year
            $anio = $anio ?? now('America/La_Paz')->format('Y');
            $filteredLogs = array_values(array_filter($logs, function($log) use ($anio) {
                return isset($log['anio']) && $log['anio'] == $anio;
            }));
            $periodo = "Año: " . $anio;
            $tituloReporte .= " (ANUAL)";
        }

        // Sort by date/time (descending)
        usort($filteredLogs, function($a, $b) {
            return ($b['timestamp'] ?? 0) <=> ($a['timestamp'] ?? 0);
        });

        // Group by carrera
        $logsPorCarrera = [];
        foreach ($filteredLogs as $log) {
            $carrera = $log['carrera'] ?? 'Sin Carrera';
            $logsPorCarrera[$carrera][] = $log;
        }
        ksort($logsPorCarrera);

        $pdf = Pdf::loadView('reports.auditoria_descargas', [
            'logsPorCarrera' => $logsPorCarrera,
            'anio'           => $anio, // Keep for backward compatibility/meta
            'periodo'        => $periodo,
            'titulo'         => $tituloReporte,
            'fecha_generacion' => now('America/La_Paz')->format('d/m/Y H:i:s'),
            'total_descargas'  => count($filteredLogs),
        ])->setPaper('a4', 'landscape');

        $filename = "reporte_auditoria_descargas_" . ($anio ?? "rango") . ".pdf";
        return $pdf->stream($filename);
    }
}
