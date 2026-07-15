<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Ingreso;
use Illuminate\Http\Request;

class IngresoController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $ingresos = $proyecto->ingresos()->orderBy('fecha', 'desc')->paginate(15);
        $totalIngresos = $proyecto->ingresos()->sum('monto');
        
        return view('proyecto.ingresos.index', compact('proyecto', 'ingresos', 'totalIngresos'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'fecha' => 'required|date',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'notas' => 'nullable|string',
            'archivo' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('archivo')) {
            $validated['archivo'] = $request->file('archivo')->store('comprobantes/ingresos', 'public');
        }

        $proyecto->ingresos()->create($validated);

        return back()->with('success', 'Ingreso registrado exitosamente.');
    }

    public function destroy(Proyecto $proyecto, Ingreso $ingreso)
    {
        // Solo permitir eliminar ingresos manuales (sin pago_id)
        if ($ingreso->pago_id) {
            return back()->with('error', 'No se puede eliminar un ingreso autogenerado por cobranza. Anule el pago primero.');
        }

        $ingreso->delete();
        return back()->with('success', 'Ingreso eliminado.');
    }
}
