<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\DocumentoController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
        'carreras' => \App\Models\Carrera::all(),
        'recentDocuments' => \App\Models\Documento::with(['autores', 'carrera', 'usuario', 'area'])
            ->where('estado', true) // Only visible documents
            ->when(request('search'), function($query, $search) {
                $terms = explode(' ', $search);
                $query->where(function($q) use ($terms) {
                    foreach ($terms as $term) {
                        $term = trim($term);
                        if ($term !== '') {
                            $q->where(function($subQ) use ($term) {
                                $subQ->where('titulo', 'like', '%'.$term.'%')
                                     ->orWhere('resumen', 'like', '%'.$term.'%')
                                     ->orWhere('anio', 'like', '%'.$term.'%')
                                     ->when(is_numeric($term), function($q2) use ($term) {
                                         return $q2->orWhere('anio', (int)$term);
                                     })
                                     ->orWhereHas('autores', function($authorQ) use ($term) {
                                         $authorQ->where('nombres', 'like', '%'.$term.'%')
                                                 ->orWhere('apellidos', 'like', '%'.$term.'%')
                                                 ->orWhere(\DB::raw("CONCAT(nombres, ' ', apellidos)"), 'like', '%'.$term.'%');
                                     })
                                     ->orWhereHas('modalidad', function($modQ) use ($term) {
                                         $modQ->where('nombreModalidad', 'like', '%'.$term.'%');
                                     })
                                     ->orWhereHas('area', function($areaQ) use ($term) {
                                         $areaQ->where('nombreArea', 'like', '%'.$term.'%');
                                     });
                            });
                        }
                    }
                });
            })
            ->when(request('carrera_id'), function($query, $carreraId) {
                $query->where('idCarrera', $carreraId);
            })
            ->when(request('autor_id'), function($query, $autorId) {
                $query->whereHas('autores', function($q) use ($autorId) {
                    $q->where('autores.idAutor', $autorId);
                });
            })
            ->when(request('modalidad_id'), function($query, $modalidadId) {
                $query->where('idModalidad', $modalidadId);
            })
            ->when(request('anio'), function($query, $anio) {
                $query->where('anio', $anio);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(),
        'filters' => request()->all(['search', 'carrera_id', 'autor_id', 'modalidad_id', 'anio', 'section']),
        'autores' => \App\Models\Autor::withCount('documentos')->get(),
        'modalidades' => \App\Models\Modalidad::withCount('documentos')->get(),
        'fechas' => \App\Models\Documento::selectRaw('anio, COUNT(*) as total')
            ->groupBy('anio')
            ->orderByDesc('anio')
            ->get(),
    ]);
})->name('home');

// Google OAuth routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// Protected PDF serve route — requires authentication
Route::get('/pdf/serve/{documento}', [DocumentoController::class, 'servePdf'])
    ->middleware('auth')
    ->name('pdf.serve');

Route::get('/documento/{documento}', function (\App\Models\Documento $documento) {
    if (!$documento->estado) {
        abort(404);
    }
    
    $documento->load(['autores', 'carrera', 'modalidad', 'usuario', 'area']);
    
    return Inertia::render('Public/Show', [
        'documento' => $documento,
        'autores' => \App\Models\Autor::withCount('documentos')->get(),
        'modalidades' => \App\Models\Modalidad::withCount('documentos')->get(),
        'fechas' => \App\Models\Documento::selectRaw('anio, COUNT(*) as total')
            ->groupBy('anio')
            ->orderByDesc('anio')
            ->get(),
    ]);
})->name('public.documento.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        // Stats for cards
        $stats = [
            'totalDocumentos' => \App\Models\Documento::count(),
            'totalUsuarios' => \App\Models\User::count(),
            'totalCarreras' => \App\Models\Carrera::count(),
            'totalAutores' => \App\Models\Autor::count(),
            'totalModalidades' => \App\Models\Modalidad::count(),
        ];

        // Chart 1: Documents per Month (Current Year Jan-Dec)
        $monthlyCounts = \App\Models\Documento::selectRaw('MONTH(created_at) as month, count(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $documentsPerMonth = [];
        for ($i = 1; $i <= 12; $i++) {
            $documentsPerMonth[] = [
                'month' => $i,
                'year' => date('Y'),
                'count' => $monthlyCounts[$i] ?? 0
            ];
        }

        // Chart 2: Documents per Day (Current Week Mon-Sun)
        // WEEKDAY returns 0 = Monday, 6 = Sunday
        $dailyCounts = \App\Models\Documento::selectRaw('WEEKDAY(created_at) as weekday, count(*) as count')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->groupBy('weekday')
            ->pluck('count', 'weekday')
            ->toArray();

        $documentsPerDay = [];
        $days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        foreach ($days as $index => $day) {
            $documentsPerDay[] = [
                'day' => $day,
                'count' => $dailyCounts[$index] ?? 0,
                'date' => now()->startOfWeek()->addDays($index)->format('Y-m-d')
            ];
        }

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'charts' => [
                'documentsPerMonth' => $documentsPerMonth,
                'documentsPerDay' => $documentsPerDay
            ],
            'documentosRecientes' => \App\Models\Documento::with(['carrera', 'autores', 'usuario'])
                ->latest('created_at')
                ->take(5)
                ->get()
        ]);
    })->name('dashboard');

    Route::middleware(['admin'])->group(function () {
        Route::post('roles/{rol}/toggle-status', [\App\Http\Controllers\RolController::class, 'toggleStatus'])->name('roles.toggle-status');
        Route::resource('roles', \App\Http\Controllers\RolController::class)->parameters(['roles' => 'rol']);
        Route::post('usuarios/{usuario}/toggle-status', [\App\Http\Controllers\UsuarioController::class, 'toggleStatus'])->name('usuarios.toggle-status');
        Route::resource('usuarios', \App\Http\Controllers\UsuarioController::class)->parameters(['usuarios' => 'usuario']);
    });

    Route::resource('carreras', \App\Http\Controllers\CarreraController::class)->parameters(['carreras' => 'carrera']);
    Route::resource('modalidades', \App\Http\Controllers\ModalidadController::class)->parameters(['modalidades' => 'modalidad']);
    Route::post('autores/import', [\App\Http\Controllers\AutorController::class, 'import'])->name('autores.import');
    Route::resource('autores', \App\Http\Controllers\AutorController::class)->parameters(['autores' => 'autor']);
    Route::resource('areas', \App\Http\Controllers\AreaController::class)->parameters(['areas' => 'area']);
    Route::get('documentos/reporte', [\App\Http\Controllers\DocumentoController::class, 'generateReport'])->name('documentos.reporte');
    Route::get('documentos/reporte-autor', [\App\Http\Controllers\DocumentoController::class, 'generateReportByAuthor'])->name('documentos.reporte_autor'); // New route
    Route::get('reporte-auditoria', [\App\Http\Controllers\ReporteAuditoriaController::class, 'generateReport'])->name('reporte.auditoria');
    Route::resource('documentos', \App\Http\Controllers\DocumentoController::class)->parameters(['documentos' => 'documento']);
    
});

require __DIR__.'/settings.php';
        