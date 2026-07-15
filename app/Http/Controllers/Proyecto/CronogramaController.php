<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Cliente;
use App\Models\CronogramaPago;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CronogramaController extends Controller
{
    public function index(Request $request, Proyecto $proyecto)
    {
        $query = $proyecto->cronogramaPagos()->with('cliente', 'lote');
        
        if ($request->has('cliente') && $request->cliente != '') {
            $query->where('cliente_id', $request->cliente);
        }

        if ($request->has('estado') && $request->estado != '') {
            if ($request->estado != 'todos') {
                $query->where('estado', $request->estado);
            }
        } else {
            // Si hay un cliente seleccionado y no hay estado, mostrar todo su historial
            if (!($request->has('cliente') && $request->cliente != '')) {
                // Por defecto mostrar pendientes o atrasados
                $query->whereIn('estado', ['pendiente', 'atrasado']);
            }
        }

        $cuotas = $query->orderBy('fecha_vencimiento', 'asc')->paginate(20);
        $clientes = $proyecto->clientes()->where('estado', 'financiamiento')->get();

        return view('proyecto.cobranza.index', compact('proyecto', 'cuotas', 'clientes'));
    }

    public function generar(Request $request, Proyecto $proyecto, Cliente $cliente)
    {
        // Validar que no tenga cronograma ya generado (o se puede regenerar si se desea)
        if ($cliente->cronogramaPagos()->exists()) {
            return back()->with('error', 'El cronograma ya ha sido generado para este cliente.');
        }

        $cuotas = $cliente->numero_cuotas;
        $montoCuota = $cliente->cuota_mensual;
        $fechaInicio = Carbon::parse($request->input('fecha_inicio', now()->addMonth()));

        // Generar N cuotas
        for ($i = 1; $i <= $cuotas; $i++) {
            $proyecto->cronogramaPagos()->create([
                'cliente_id' => $cliente->id,
                'lote_id' => $cliente->lote_id,
                'numero_cuota' => $i,
                'fecha_vencimiento' => $fechaInicio->copy()->addMonths($i - 1)->toDateString(),
                'monto' => $montoCuota,
                'estado' => 'pendiente'
            ]);
        }

        return back()->with('success', "Cronograma de $cuotas cuotas generado exitosamente.");
    }
}
