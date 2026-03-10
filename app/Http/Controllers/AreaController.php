<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Http\Requests\StoreAreaRequest;
use App\Http\Requests\UpdateAreaRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AreaController extends Controller
{
    public function index(Request $request)
    {
        $areas = Area::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombreArea', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Areas/Index', [
            'areas' => $areas,
            'filters' => $request->only(['search']),
            'stats' => [
                'totalAreas' => Area::count(),
                'totalDocumentos' => 0, // Pending implementation of relationship in Documento
                'activos' => Area::where('estado', true)->count(),
                'inactivos' => Area::where('estado', false)->count(),
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Areas/Create');
    }

    public function store(StoreAreaRequest $request)
    {
        Area::create($request->validated());
        return back()->with('success', 'Área creada correctamente.');
    }

    public function show(Area $area)
    {
        return Inertia::render('Areas/Show', ['area' => $area]);
    }

    public function edit(Area $area)
    {
        return Inertia::render('Areas/Edit', ['area' => $area]);
    }

    public function update(UpdateAreaRequest $request, Area $area)
    {
        $area->update($request->validated());
        return back()->with('success', 'Área actualizada correctamente.');
    }

    public function destroy(Area $area)
    {
        $area->forceDelete();
        return redirect()->back()->with('success', 'Área eliminada correctamente.');
    }
}
