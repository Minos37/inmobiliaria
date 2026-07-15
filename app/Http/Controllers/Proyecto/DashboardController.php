<?php

namespace App\Http\Controllers\Proyecto;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Proyecto $proyecto)
    {
        $totalLotes = $proyecto->lotes()->count();
        $lotesVendidos = $proyecto->lotes()->where('estado', 'Vendido')->count();
        $lotesDisponibles = $proyecto->lotes()->where('estado', 'Libre')->count();
        $totalClientes = $proyecto->clientes()->count();
        
        $mesActual = now()->format('Y-m');
        $startMes = Carbon::parse($mesActual . '-01')->startOfMonth();
        $endMes = Carbon::parse($mesActual . '-01')->endOfMonth();

        $ingresosMes = $proyecto->ingresos()->whereBetween('fecha', [$startMes, $endMes])->sum('monto');

        // Histórico finanzas para dashboard
        $historicoFinanzas = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $start = $m->copy()->startOfMonth();
            $end = $m->copy()->endOfMonth();

            $historicoFinanzas[] = [
                'mes' => $m->translatedFormat('M y'),
                'ingresos' => $proyecto->ingresos()->whereBetween('fecha', [$start, $end])->sum('monto'),
                'egresos' => $proyecto->egresos()->whereBetween('fecha', [$start, $end])->sum('monto')
            ];
        }

        return view('proyecto.dashboard', compact(
            'proyecto', 'totalLotes', 'lotesVendidos', 'lotesDisponibles', 'totalClientes', 'ingresosMes', 'historicoFinanzas'
        ));
    }
}
