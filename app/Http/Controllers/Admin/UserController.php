<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles', 'proyectos')->paginate(10);
        $roles = Role::all();
        $proyectos = \App\Models\Proyecto::all();
        
        return view('admin.users.index', compact('users', 'roles', 'proyectos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'usuario' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8',
            'rol' => 'required|string|exists:roles,name',
            'proyectos' => 'nullable|array',
            'proyectos.*' => 'exists:proyectos,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'usuario' => $validated['usuario'],
            'password' => Hash::make($validated['password']),
            'rol' => $validated['rol'],
        ]);

        $user->assignRole($validated['rol']);

        if (!empty($validated['proyectos'])) {
            $user->proyectos()->sync($validated['proyectos']);
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'usuario' => 'required|string|max:255|unique:users,usuario,' . $user->id,
            'password' => 'nullable|string|min:8',
            'rol' => 'required|string|exists:roles,name',
            'proyectos' => 'nullable|array',
            'proyectos.*' => 'exists:proyectos,id',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'usuario' => $validated['usuario'],
            'rol' => $validated['rol'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        $user->syncRoles([$validated['rol']]);

        if (isset($validated['proyectos'])) {
            $user->proyectos()->sync($validated['proyectos']);
        } else {
            $user->proyectos()->detach();
        }

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado.');
    }
}
