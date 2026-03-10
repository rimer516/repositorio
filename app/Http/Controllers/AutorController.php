<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Http\Requests\StoreAutorRequest;
use App\Http\Requests\UpdateAutorRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AutorImport;

class AutorController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new AutorImport, $request->file('file'));
            return back()->with('success', 'Autores importados correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar autores: ' . $e->getMessage());
        }
    }
    public function index(Request $request)
    {
        $autores = Autor::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombres', 'like', "%{$search}%")
                      ->orWhere('apellidos', 'like', "%{$search}%")
                      ->orWhere('ci', 'like', "%{$search}%");
            })
            ->orderBy('idAutor', 'desc')
            ->paginate(10)
            ->withQueryString();

        $statsResult = Autor::selectRaw('COUNT(*) as total, SUM(CASE WHEN estado = 1 THEN 1 ELSE 0 END) as activos, SUM(CASE WHEN estado = 0 THEN 1 ELSE 0 END) as inactivos')->first();

        $stats = [
            'totalAutores' => $statsResult->total,
            'activos' => (int)$statsResult->activos,
            'inactivos' => (int)$statsResult->inactivos,
        ];

        return Inertia::render('Autores/Index', [
            'autores' => $autores,
            'filters' => $request->only(['search']),
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('Autores/Create');
    }

    public function store(StoreAutorRequest $request)
    {
        Autor::create($request->validated());

        return back()->with('success', 'Autor creado correctamente.');
    }

    public function edit(Autor $autor)
    {
        return Inertia::render('Autores/Edit', [
            'autor' => $autor
        ]);
    }

    public function update(UpdateAutorRequest $request, Autor $autor)
    {
        $autor->update($request->validated());

        return back()->with('success', 'Autor actualizado correctamente.');
    }

    public function destroy(Autor $autor)
    {
        $autor->delete(); // Physical delete

        return redirect()->back()->with('success', 'Autor eliminado correctamente.');
    }
}
