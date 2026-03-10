<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Carrera;
use App\Models\Modalidad;
use App\Models\Autor;
use App\Models\Area;
use App\Http\Requests\StoreDocumentoRequest;
use App\Http\Requests\UpdateDocumentoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentoController extends Controller
{
    public function index(Request $request)
    {
        $documentos = Documento::with(['carrera', 'modalidad', 'area', 'autores', 'usuario'])
            ->when($request->search, function ($query, $search) {
                $terms = explode(' ', $search);
                $query->where(function($q) use ($terms) {
                    foreach ($terms as $term) {
                        $term = trim($term);
                        if ($term !== '') {
                            $q->where(function($subQ) use ($term) {
                                $subQ->where('titulo', 'like', "%{$term}%")
                                     ->orWhere('resumen', 'like', "%{$term}%")
                                     ->orWhere('anio', 'like', "%{$term}%")
                                     ->when(is_numeric($term), function($q2) use ($term) {
                                         return $q2->orWhere('anio', (int)$term);
                                     })
                                     ->orWhereHas('autores', function ($authorQ) use ($term) {
                                         $authorQ->where('nombres', 'like', "%{$term}%")
                                                 ->orWhere('apellidos', 'like', "%{$term}%")
                                                 ->orWhere(\DB::raw("CONCAT(nombres, ' ', apellidos)"), 'like', "%{$term}%");
                                     })
                                     ->orWhereHas('modalidad', function ($modQ) use ($term) {
                                         $modQ->where('nombreModalidad', 'like', "%{$term}%");
                                     })
                                     ->orWhereHas('area', function ($areaQ) use ($term) {
                                         $areaQ->where('nombreArea', 'like', "%{$term}%");
                                     });
                            });
                        }
                    }
                });
            })
            ->when($request->carrera, function ($query, $carrera) {
                $query->where('idCarrera', $carrera);
            })
            ->when($request->area, function ($query, $area) {
                $query->where('idArea', $area);
            })
            ->when($request->autor, function ($query, $autor) {
                $query->whereHas('autores', function ($q) use ($autor) {
                    $q->where(\DB::raw("CONCAT(nombres, ' ', apellidos)"), 'like', "%{$autor}%")
                      ->orWhere('nombres', 'like', "%{$autor}%")
                      ->orWhere('apellidos', 'like', "%{$autor}%");
                });
            })
            ->when($request->anio, function ($query, $anio) {
                $query->where('anio', $anio);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Documentos/Index', [
            'documentos' => $documentos,
            'carreras' => Carrera::where('estado', true)->get(),
            'areas' => Area::where('estado', true)->get(),
            // Pass all active authors for the report dropdown
            'autoresList' => \App\Models\Autor::where('estado', true)
                ->select('idAutor', 'nombres', 'apellidos', 'ci')
                ->orderBy('nombres')
                ->get(), 
            'filters' => $request->only(['search', 'carrera', 'area', 'autor', 'anio']),
            'stats' => [
                'totalDocumentos' => Documento::count(),
                'documentosAnio' => Documento::whereYear('fecha_subida', date('Y'))->count(),
                'activos' => Documento::where('estado', true)->count(),
                'inactivos' => Documento::where('estado', false)->count(),
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Documentos/Create', [
            'carreras' => Carrera::where('estado', true)->get(),
            'modalidades' => Modalidad::where('estado', true)->get(),
            'areas' => Area::where('estado', true)->get(),
            'autores' => Autor::where('estado', true)->get(),
        ]);
    }

    public function store(StoreDocumentoRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('archivo_pdf')) {
            $path = $request->file('archivo_pdf')->store('documentos', 'public');
            $data['archivo_pdf'] = $path;
        }

        // Set default user if not provided (though request validation usually handles this if implicit)
        // If the user didn't send idUsuario, we default to Auth user
        if (!isset($data['idUsuario'])) {
             $data['idUsuario'] = Auth::id();
        }

        $documento = Documento::create($data);

        if (isset($data['autores'])) {
            $documento->autores()->sync($data['autores']);
        }

        return back()->with('success', 'Documento subido correctamente.');
    }

    public function edit(Documento $documento)
    {
        $documento->load('autores');
        
        return Inertia::render('Documentos/Edit', [
            'documento' => $documento,
            'carreras' => Carrera::where('estado', true)->get(),
            'modalidades' => Modalidad::where('estado', true)->get(),
            'areas' => Area::where('estado', true)->get(),
            'autores' => Autor::where('estado', true)->get(),
        ]);
    }

    public function update(UpdateDocumentoRequest $request, Documento $documento)
    {
        $data = $request->validated();

        // If no new file is uploaded, remove archivo_pdf from data to prevent overwriting with null
        if (!$request->hasFile('archivo_pdf')) {
            unset($data['archivo_pdf']);
        }

        if ($request->hasFile('archivo_pdf')) {
            // Delete old file if exists
            if ($documento->archivo_pdf) {
                Storage::disk('public')->delete($documento->archivo_pdf);
            }
            $path = $request->file('archivo_pdf')->store('documentos', 'public');
            $data['archivo_pdf'] = $path;
        }

        $documento->update($data);

        if (isset($data['autores'])) {
            $documento->autores()->sync($data['autores']);
        }

        return back()->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(Documento $documento)
    {
        $documento->forceDelete(); // Force delete
        return redirect()->back()->with('success', 'Documento eliminado correctamente.');
    }
    
    /**
     * Serve a PDF file with auth protection.
     * Requires the user to be authenticated (enforced via route middleware).
     */
    public function servePdf(Documento $documento, Request $request)
    {
        // Check if user is authenticated and has permitted role
        $user = Auth::user();
        $role = $user && $user->rol ? strtolower($user->rol->nombreRol) : null;
        $hasAccess = in_array($role, ['administrador', 'estudiante']);

        if (! $hasAccess) {
            return response()->json(['error' => 'Acceso denegado.'], 403);
        }

        if (! $documento->estado) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($documento->archivo_pdf)) {
            abort(404, 'Archivo no encontrado.');
        }

        // --- Audit Logging (File-based) ---
        if (!$request->has('thumbnail')) {
            try {
                $documento->load(['carrera', 'modalidad', 'autores', 'area']);
                
                $logData = [
                    'usuario' => $user->nombre,
                    'email' => $user->email,
                    'documento' => $documento->titulo,
                    'resumen' => \Illuminate\Support\Str::limit($documento->resumen, 100),
                    'carrera' => $documento->carrera->nombreCarrera ?? 'N/A',
                    'modalidad' => $documento->modalidad->nombreModalidad ?? 'N/A',
                    'autores' => $documento->autores->map(fn($a) => $a->nombres . ' ' . $a->apellidos)->implode(', '),
                    'area' => $documento->area->nombreArea ?? 'N/A',
                    'fecha' => now('America/La_Paz')->format('d/m/Y'),
                    'hora' => now('America/La_Paz')->format('H:i:s'),
                    'timestamp' => now('America/La_Paz')->timestamp,
                    'anio' => now('America/La_Paz')->format('Y'),
                ];

                $logFile = storage_path('logs/audit_descargas.json');
                $currentLogs = [];
                if (file_exists($logFile)) {
                    $content = file_get_contents($logFile);
                    $currentLogs = json_decode($content, true) ?: [];
                }
                $currentLogs[] = $logData;
                file_put_contents($logFile, json_encode($currentLogs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            } catch (\Exception $e) {
                // Silently fail logging to not block the download, but log the error to Laravel logs
                \Log::error("Failed to log audit download: " . $e->getMessage());
            }
        }
        // ----------------------------------

        $filePath = Storage::disk('public')->path($documento->archivo_pdf);
        $fileName = basename($documento->archivo_pdf);

        if ($request->boolean('download')) {
            return response()->download($filePath, $fileName);
        }

        return response()->file(storage_path('app/public/' . $documento->archivo_pdf), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($documento->archivo_pdf) . '"'
        ]);
    }

    public function show(Documento $documento) 
    {
        $documento->load(['carrera', 'modalidad', 'autores', 'usuario', 'area']);
        return Inertia::render('Public/Show', [
            'documento' => $documento
        ]);
    }

    public function generateReport(Request $request)
    {
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;
        $anio = $request->anio;
        $mes = $request->mes;

        $query = Documento::with(['carrera', 'autores', 'usuario', 'modalidad']);

        if ($fechaInicio && $fechaFin) {
            // Priority: Date Range
            $query->whereBetween('fecha_subida', [$fechaInicio . ' 00:00:00', $fechaFin . ' 23:59:59']);
            $tituloReporte = "Reporte de Documentos ({$fechaInicio} al {$fechaFin})";
        } elseif ($anio) {
            // Annual/Monthly
            $query->where('anio', $anio);
            if ($mes) {
                $query->whereMonth('fecha_subida', $mes);
                $meses = [
                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
                ];
                $nombreMes = $meses[$mes] ?? '';
                $tituloReporte = "Reporte Mensual de Documentos - {$nombreMes} {$anio}";
            } else {
                $tituloReporte = "Reporte Anual de Documentos - {$anio}";
            }
        } else {
            // Fallback to current year if nothing provided
            $anio = date('Y');
            $query->where('anio', $anio);
            $tituloReporte = "Reporte Anual de Documentos - {$anio}";
        }

        $datos = $query->orderBy('idCarrera')
            ->orderBy('fecha_subida', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.documentos_carrera', [
            'documentos' => $datos,
            'titulo' => $tituloReporte,
            'fecha_generacion' => now()->format('d/m/Y H:i')
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("reporte_documentos_" . date('Ymd_His') . ".pdf");
    }

    public function generateReportByAuthor(Request $request)
    {
        $request->validate([
            'autor_id' => 'required|exists:autores,idAutor'
        ]);

        $autorId = $request->autor_id;
        $autor = \App\Models\Autor::findOrFail($autorId);

        $documentos = Documento::with(['carrera', 'modalidad', 'autores'])
            ->whereHas('autores', function ($query) use ($autorId) {
                $query->where('autores.idAutor', $autorId);
            })
            ->orderBy('idCarrera') // Group by career first
            ->orderBy('anio', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.documentos_autor', [
            'documentos' => $documentos,
            'autor' => $autor,
            'fecha_generacion' => now()->format('d/m/Y H:i')
        ])->setPaper('a4', 'landscape');

        return $pdf->stream("reporte_autor_{$autor->nombres}_{$autor->apellidos}.pdf");
    }
}
