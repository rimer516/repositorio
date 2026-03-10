<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Http\Requests\StoreRolRequest;
use App\Http\Requests\UpdateRolRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RolController extends Controller
{
    public function index(Request $request)
    {
        $roles = Rol::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nombreRol', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        // Stats for the dashboard
        $stats = [
            'totalRoles' => Rol::count(),
            'totalUsuarios' => Rol::withCount('usuarios')->get()->sum('usuarios_count'),
            'activos' => Rol::where('estado', true)->count(),
            'inactivos' => Rol::where('estado', false)->count(),
        ];

        return Inertia::render('Roles/Index', [
            'roles' => $roles,
            'filters' => $request->only(['search']),
            'stats' => $stats,
        ]);
    }

    public function create()
    {
        return Inertia::render('Roles/Create');
    }

    public function store(StoreRolRequest $request)
    {
        Rol::create($request->validated());

        return back()->with('success', 'Rol creado correctamente.');
    }

    public function edit(Rol $rol)
    {
        return Inertia::render('Roles/Edit', [
            'rol' => $rol
        ]);
    }

    public function update(UpdateRolRequest $request, Rol $rol)
    {
        $rol->update($request->validated());

        return back()->with('success', 'Rol actualizado correctamente.');
    }

    public function toggleStatus(Rol $rol)
    {
        $rol->update(['estado' => !$rol->estado]);
        $status = $rol->estado ? 'activado' : 'desactivado';
        return back()->with('success', "Rol {$status} correctamente.");
    }

    public function destroy(Rol $rol)
    {
        $rol->delete(); 

        return redirect()->back()->with('success', 'Rol enviado a la papelera correctamente.');
    }
}
