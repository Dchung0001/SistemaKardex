<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
        ]);

        $role = Role::create($validated);

        if ($request->wantsJson()) {
            return response()->json($role, 201);
        }

        return redirect()->route('roles.index')->with('success', 'Rol creado correctamente');
    }

    public function show(Role $role)
    {
        return response()->json($role);
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:255',
            'permissions' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ]);

        $role->update($validated);

        if ($request->wantsJson()) {
            return response()->json($role);
        }

        return redirect()->route('roles.index')->with('success', 'Rol actualizado correctamente');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return response()->json(['message' => 'No se puede eliminar un rol que tiene usuarios asignados'], 400);
        }

        $role->delete();
        return response()->json(null, 204);
    }
}
