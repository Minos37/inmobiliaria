<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Lote;
use Illuminate\Http\Request;

class LoteController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        return view('proyecto.lotes.index', compact('proyecto'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'manzana' => 'required|string|max:10',
            'numero' => 'required|integer|min:1',
            'metraje' => 'required|numeric|min:0',
            'precio_inicial' => 'required|numeric|min:0',
            'estado' => 'required|in:Libre,Reservado,Financiamiento,Vendido'
        ]);

        // Evitar duplicados manzana-numero
        if ($proyecto->lotes()->where('manzana', $validated['manzana'])->where('numero', $validated['numero'])->exists()) {
            return back()->withErrors(['numero' => 'El lote ya existe en esta manzana.']);
        }

        $proyecto->lotes()->create($validated);

        return redirect()->route('proyecto.lotes.index', $proyecto->slug)->with('success', 'Lote creado exitosamente.');
    }

    public function update(Request $request, Proyecto $proyecto, Lote $lote)
    {
        $validated = $request->validate([
            'metraje' => 'required|numeric|min:0',
            'precio_inicial' => 'required|numeric|min:0',
            'estado' => 'required|in:Libre,Reservado,Financiamiento,Vendido'
        ]);

        $lote->update($validated);

        return back()->with('success', 'Lote actualizado.');
    }

    public function destroy(Proyecto $proyecto, Lote $lote)
    {
        $lote->delete();
        return back()->with('success', 'Lote eliminado.');
    }
}
