<?php

namespace App\Http\Controllers\Global;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = Cliente::with(['proyecto', 'lote', 'asesor']);

        // Filtrar por permisos de proyectos
        if (!$user->hasRole('admin')) {
            $proyectoIds = $user->proyectos->pluck('id');
            $query->whereIn('proyecto_id', $proyectoIds);
        }

        // Filtros de búsqueda
        if ($request->has('buscar') && $request->buscar != '') {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombres', 'like', "%{$buscar}%")
                  ->orWhere('apellidos', 'like', "%{$buscar}%")
                  ->orWhere('dni', 'like', "%{$buscar}%");
            });
        }

        if ($request->has('proyecto_id') && $request->proyecto_id != '') {
            $query->where('proyecto_id', $request->proyecto_id);
        }

        if ($request->has('estado') && $request->estado != '') {
            $query->where('estado', $request->estado);
        }

        $clientes = $query->orderBy('created_at', 'desc')->paginate(20);

        // Para los filtros
        if ($user->hasRole('admin')) {
            $proyectos = Proyecto::all();
        } else {
            $proyectos = $user->proyectos;
        }

        return view('global.clientes.index', compact('clientes', 'proyectos'));
    }
}
