<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardGeneralController extends Controller
{
    public function index()
    {
        // Si es dueño, ve datos de todos los proyectos. Si es asesor, solo de sus proyectos.
        $user = auth()->user();
        if ($user->hasRole('dueño')) {
            $proyectos = \App\Models\Proyecto::all();
            $clientesIds = \App\Models\Cliente::pluck('id');
            $lotesQuery = \App\Models\Lote::query();
            $ingresosTotal = \App\Models\Ingreso::sum('monto');
            $egresosTotal = \App\Models\Egreso::sum('monto');
        } else {
            $proyectos = $user->proyectos;
            $proyectoIds = $proyectos->pluck('id');
            $clientesIds = \App\Models\Cliente::whereIn('proyecto_id', $proyectoIds)->pluck('id');
            $lotesQuery = \App\Models\Lote::whereIn('proyecto_id', $proyectoIds);
            $ingresosTotal = \App\Models\Ingreso::whereIn('proyecto_id', $proyectoIds)->sum('monto');
            $egresosTotal = \App\Models\Egreso::whereIn('proyecto_id', $proyectoIds)->sum('monto');
        }

        $totalProyectos = $proyectos->count();
        $totalClientes = count($clientesIds);
        $totalLotes = $lotesQuery->count();
        $lotesVendidos = $lotesQuery->where('estado', 'Vendido')->count();
        
        $flujoCaja = $ingresosTotal - $egresosTotal;

        return view('dashboard.general', compact(
            'totalProyectos', 'totalClientes', 'totalLotes', 'lotesVendidos', 
            'ingresosTotal', 'egresosTotal', 'flujoCaja', 'proyectos'
        ));
    }
}
