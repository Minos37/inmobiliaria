<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FlujoCajaController extends Controller
{
    public function index(Request $request, Proyecto $proyecto)
    {
        $mes = $request->input('mes', now()->format('Y-m'));
        $fechaInicio = Carbon::parse($mes . '-01')->startOfMonth();
        $fechaFin = $fechaInicio->copy()->endOfMonth();

        $ingresosMes = $proyecto->ingresos()->whereBetween('fecha', [$fechaInicio, $fechaFin])->sum('monto');
        $egresosMes = $proyecto->egresos()->whereBetween('fecha', [$fechaInicio, $fechaFin])->sum('monto');
        $balanceMes = $ingresosMes - $egresosMes;

        $totalIngresos = $proyecto->ingresos()->sum('monto');
        $totalEgresos = $proyecto->egresos()->sum('monto');
        $balanceTotal = $totalIngresos - $totalEgresos;

        // Histórico por meses (últimos 6 meses)
        $historico = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $start = $m->copy()->startOfMonth();
            $end = $m->copy()->endOfMonth();

            $ing = $proyecto->ingresos()->whereBetween('fecha', [$start, $end])->sum('monto');
            $egr = $proyecto->egresos()->whereBetween('fecha', [$start, $end])->sum('monto');

            $historico[] = [
                'mes' => $m->translatedFormat('M Y'),
                'ingresos' => $ing,
                'egresos' => $egr
            ];
        }

        return view('proyecto.flujo_caja.index', compact(
            'proyecto', 'mes', 'ingresosMes', 'egresosMes', 'balanceMes', 
            'totalIngresos', 'totalEgresos', 'balanceTotal', 'historico'
        ));
    }

    public function pdf(Request $request, Proyecto $proyecto)
    {
        $mes = $request->input('mes', now()->format('Y-m'));
        $fechaInicio = Carbon::parse($mes . '-01')->startOfMonth();
        $fechaFin = $fechaInicio->copy()->endOfMonth();

        $ingresos = $proyecto->ingresos()->whereBetween('fecha', [$fechaInicio, $fechaFin])->get();
        $egresos = $proyecto->egresos()->whereBetween('fecha', [$fechaInicio, $fechaFin])->get();

        $ingresosMes = $ingresos->sum('monto');
        $egresosMes = $egresos->sum('monto');
        $balanceMes = $ingresosMes - $egresosMes;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('proyecto.flujo_caja.pdf', compact(
            'proyecto', 'mes', 'ingresos', 'egresos', 'ingresosMes', 'egresosMes', 'balanceMes'
        ));

        return $pdf->download('reporte-flujo-caja-' . $mes . '.pdf');
    }
}
