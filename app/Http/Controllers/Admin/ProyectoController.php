<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::paginate(10);
        return view('admin.proyectos.index', compact('proyectos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:20',
            'ubicacion' => 'required|string|max:255',
            'departamento' => 'required|string|max:100',
            'provincia' => 'required|string|max:100',
            'distrito' => 'required|string|max:100',
            'descripcion' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['nombre']);
        Proyecto::create($validated);

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto creado exitosamente.');
    }

    public function update(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:20',
            'ubicacion' => 'required|string|max:255',
            'departamento' => 'required|string|max:100',
            'provincia' => 'required|string|max:100',
            'distrito' => 'required|string|max:100',
            'descripcion' => 'required|string',
        ]);

        $validated['slug'] = Str::slug($validated['nombre']);
        $proyecto->update($validated);

        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto actualizado exitosamente.');
    }

    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();
        return redirect()->route('admin.proyectos.index')->with('success', 'Proyecto eliminado.');
    }
}
