<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Http\Requests\StoreCarreraRequest;
use App\Http\Requests\UpdateCarreraRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CarreraController extends Controller
{
    public function index(Request $request)
    {
        $carreras = Carrera::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombreCarrera', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Carreras/Index', [
            'carreras' => $carreras,
            'filters' => $request->only(['search']),
            'stats' => [
                'totalCarreras' => Carrera::count(),
                'totalDocumentos' => Carrera::withCount('documentos')->get()->sum('documentos_count'),
                'activos' => Carrera::where('estado', true)->count(),
                'inactivos' => Carrera::where('estado', false)->count(),
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Carreras/Create');
    }

    public function store(StoreCarreraRequest $request)
    {
        Carrera::create($request->validated());
        return back()->with('success', 'Carrera creada correctamente.');
    }

    public function edit(Carrera $carrera)
    {
        return Inertia::render('Carreras/Edit', ['carrera' => $carrera]);
    }

    public function update(UpdateCarreraRequest $request, Carrera $carrera)
    {
        $carrera->update($request->validated());
        return back()->with('success', 'Carrera actualizada correctamente.');
    }

    public function destroy(Carrera $carrera)
    {
        $carrera->forceDelete();
        return redirect()->back()->with('success', 'Carrera eliminada correctamente.');
    }
}
