<?php

namespace App\Http\Controllers;

use App\Models\Modalidad;
use App\Http\Requests\StoreModalidadRequest;
use App\Http\Requests\UpdateModalidadRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ModalidadController extends Controller
{
    public function index(Request $request)
    {
        $modalidades = Modalidad::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombreModalidad', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Modalidades/Index', [
            'modalidades' => $modalidades,
            'filters' => $request->only(['search']),
            'stats' => [
                'totalModalidades' => Modalidad::count(),
                'totalDocumentos' => Modalidad::withCount('documentos')->get()->sum('documentos_count'),
                'activos' => Modalidad::where('estado', true)->count(),
                'inactivos' => Modalidad::where('estado', false)->count(),
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Modalidades/Create');
    }

    public function store(StoreModalidadRequest $request)
    {
        Modalidad::create($request->validated());
        return back()->with('success', 'Modalidad creada correctamente.');
    }

    public function edit(Modalidad $modalidad)
    {
        return Inertia::render('Modalidades/Edit', ['modalidad' => $modalidad]);
    }

    public function update(UpdateModalidadRequest $request, Modalidad $modalidad)
    {
        $modalidad->update($request->validated());
        return back()->with('success', 'Modalidad actualizada correctamente.');
    }

    public function destroy(Modalidad $modalidad)
    {
        $modalidad->forceDelete();
        return redirect()->back()->with('success', 'Modalidad eliminada correctamente.');
    }
}
