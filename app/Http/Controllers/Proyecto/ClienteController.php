<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Cliente;
use App\Models\Lote;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $clientes = $proyecto->clientes()->with('lote', 'asesor')->paginate(15);
        $lotes = $proyecto->lotes()->where('estado', '!=', 'Vendido')->get();
        $asesores = \App\Models\User::where('rol', 'asesor')->get();
        return view('proyecto.clientes.index', compact('proyecto', 'clientes', 'lotes', 'asesores'));
    }

    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'lote_id' => 'nullable|exists:lotes,id',
            'asesor_id' => 'required|exists:users,id',
            'estado' => 'required|in:financiamiento,reservado,contado,desistido',
            'precio_lote' => 'numeric|min:0',
            'cuota_mensual' => 'numeric|min:0',
            'numero_cuotas' => 'integer|min:0'
        ]);

        $validated['proyecto_id'] = $proyecto->id;
        $validated['fecha_registro'] = now()->toDateString(); // Añadir fecha por defecto

        $cliente = Cliente::create($validated);

        // Update lote status if assigned
        if ($cliente->lote_id) {
            $lote = Lote::find($cliente->lote_id);
            if ($validated['estado'] == 'reservado') $lote->update(['estado' => 'Reservado']);
            elseif ($validated['estado'] == 'financiamiento') $lote->update(['estado' => 'Financiamiento']);
            elseif ($validated['estado'] == 'contado') $lote->update(['estado' => 'Vendido']);
        }

        return back()->with('success', 'Cliente registrado exitosamente.');
    }

    public function update(Request $request, Proyecto $proyecto, Cliente $cliente)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'dni' => 'required|string|max:20',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'direccion' => 'nullable|string|max:255',
            'asesor_id' => 'required|exists:users,id',
            'estado' => 'required|in:financiamiento,reservado,contado,desistido',
            'lote_id' => 'nullable|exists:lotes,id',
            'precio_lote' => 'numeric|min:0',
            'numero_cuotas' => 'integer|min:0',
            'cuota_mensual' => 'numeric|min:0',
        ]);

        $oldEstado = $cliente->estado;
        $oldLoteId = $cliente->lote_id;
        
        $cliente->update($validated);

        // Si cambió el lote, liberar el anterior
        if ($oldLoteId && $oldLoteId != $validated['lote_id']) {
            Lote::where('id', $oldLoteId)->update(['estado' => 'Libre']);
        }

        // Actualizar el estado del lote actual
        if ($cliente->lote_id) {
            $lote = Lote::find($cliente->lote_id);
            if ($validated['estado'] == 'reservado') $lote->update(['estado' => 'Reservado']);
            elseif ($validated['estado'] == 'financiamiento') $lote->update(['estado' => 'Financiamiento']);
            elseif ($validated['estado'] == 'contado') $lote->update(['estado' => 'Vendido']);
            elseif ($validated['estado'] == 'desistido') $lote->update(['estado' => 'Libre']);
        }

        return back()->with('success', 'Cliente actualizado exitosamente.');
    }

    public function show(Proyecto $proyecto, Cliente $cliente)
    {
        $cliente->load('lote', 'asesor', 'cronogramaPagos');
        
        $pagos = $cliente->cronogramaPagos()->orderBy('numero_cuota', 'asc')->orderBy('fecha_vencimiento', 'asc')->get();
        $totalPagado = $pagos->whereIn('estado', ['pagado', 'amortizacion', 'reservado'])->sum('monto');
        
        $precioLote = $cliente->precio_lote ?? 0;
        $saldoPendiente = $precioLote - $totalPagado;
        if ($saldoPendiente < 0) $saldoPendiente = 0;
        
        $progreso = $precioLote > 0 ? min(100, round(($totalPagado / $precioLote) * 100, 1)) : 0;

        return view('proyecto.clientes.show', compact('proyecto', 'cliente', 'pagos', 'totalPagado', 'saldoPendiente', 'progreso'));
    }

    public function destroy(Proyecto $proyecto, Cliente $cliente)
    {
        if ($cliente->lote_id) {
            Lote::where('id', $cliente->lote_id)->update(['estado' => 'Libre']);
        }
        $cliente->delete();
        return back()->with('success', 'Cliente eliminado.');
    }
}
