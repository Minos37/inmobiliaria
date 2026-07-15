<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Pago;
use App\Models\CronogramaPago;
use App\Models\Ingreso;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function store(Request $request, Proyecto $proyecto)
    {
        $validated = $request->validate([
            'cronograma_id' => 'required|exists:cronograma_pagos,id',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'required|date',
            'estado_pago' => 'required|in:pagado,amortizacion,reservado',
            'archivo_comprobante' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'notas' => 'nullable|string'
        ]);

        $cronograma = CronogramaPago::findOrFail($validated['cronograma_id']);

        $rutaArchivo = null;
        if ($request->hasFile('archivo_comprobante')) {
            $rutaArchivo = $request->file('archivo_comprobante')->store('comprobantes', 'public');
        }

        // Crear el Pago
        $pago = Pago::create([
            'proyecto_id' => $proyecto->id,
            'cliente_id' => $cronograma->cliente_id,
            'lote_id' => $cronograma->lote_id,
            'fecha_pago' => $validated['fecha_pago'],
            'fecha_inicio' => $cronograma->fecha_vencimiento,
            'fecha_final' => $cronograma->fecha_vencimiento,
            'monto' => $validated['monto'],
            'estado' => 'pagado',
            'notas' => $validated['notas'],
            'archivo_comprobante' => $rutaArchivo,
        ]);

        // Actualizar Cronograma
        $cronograma->update([
            'estado' => $validated['estado_pago'],
            'fecha_pago' => $validated['fecha_pago'],
            'notas' => $validated['notas'],
            'comprobante' => $rutaArchivo
        ]);

        // Registrar como Ingreso Global
        Ingreso::create([
            'proyecto_id' => $proyecto->id,
            'cliente_id' => $cronograma->cliente_id,
            'lote_id' => $cronograma->lote_id,
            'pago_id' => $pago->id,
            'fecha' => $validated['fecha_pago'],
            'monto' => $validated['monto'],
            'concepto' => 'Pago de Cuota N° ' . $cronograma->numero_cuota . ' - Lote ' . ($cronograma->lote->numero ?? 'N/A'),
            'archivo' => $rutaArchivo,
            'notas' => 'Ingreso automático desde registro de pago'
        ]);

        return back()->with('success', 'Pago registrado exitosamente.');
    }

    public function recibo(Proyecto $proyecto, Pago $pago)
    {
        $pago->load('cliente', 'lote');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('proyecto.cobranza.recibo', compact('proyecto', 'pago'));
        return $pdf->stream('recibo-' . $pago->id . '.pdf');
    }
}
