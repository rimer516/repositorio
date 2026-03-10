<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $usuarios = User::with('rol')
            ->when($request->search, function ($query, $search) {
                $query->where('nombre', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($request->role, function ($query, $role) {
                $query->where('idRol', $role);
            })
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Usuarios/Index', [
            'usuarios' => $usuarios,
            'roles' => Rol::all(),
            'filters' => $request->only(['search', 'role']),
            'stats' => [
                'totalUsuarios' => User::count(),
                'totalDocumentos' => User::withCount('documentos')->get()->sum('documentos_count'),
                'activos' => User::where('estado', true)->count(),
                'inactivos' => User::where('estado', false)->count(),
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('Usuarios/Create', [
            'roles' => Rol::where('estado', true)->get()
        ]);
    }

    public function store(StoreUsuarioRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return back()->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        return Inertia::render('Usuarios/Edit', [
            'usuario' => $usuario,
            'roles' => Rol::where('estado', true)->get()
        ]);
    }

    public function update(UpdateUsuarioRequest $request, User $usuario)
    {
        $data = $request->validated();
        
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $usuario->update($data);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleStatus(User $usuario)
    {
        $usuario->update(['estado' => !$usuario->estado]);
        $status = $usuario->estado ? 'activado' : 'desactivado';
        return back()->with('success', "Usuario {$status} correctamente.");
    }

    public function destroy(User $usuario)
    {
        // For security, disable direct deletion if preferred, or keep as soft delete
        $usuario->delete(); 
        return redirect()->back()->with('success', 'Usuario enviado a la papelera correctamente.');
    }
}
