<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Egreso;
use Illuminate\Http\Request;

class EgresoController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $egresos = $proyecto->egresos()->orderBy('fecha', 'desc')->paginate(15);
        $totalEgresos = $proyecto->egresos()->sum('monto');
        
        return view('proyecto.egresos.index', compact('proyecto', 'egresos', 'totalEgresos'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'categoria' => 'required|string|max:100',
            'monto' => 'required|numeric|min:0.01',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('archivo')) {
            $validated['archivo'] = $request->file('archivo')->store('comprobantes/egresos', 'public');
        }

        $proyecto->egresos()->create($validated);

        return back()->with('success', 'Egreso registrado exitosamente.');
    }

    public function destroy(Proyecto $proyecto, Egreso $egreso)
    {
        $egreso->delete();
        return back()->with('success', 'Egreso eliminado.');
    }
}
