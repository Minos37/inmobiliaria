<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardGeneralController;
use App\Http\Middleware\EnsureProyectoAccess;
use Illuminate\Support\Facades\Route;

// Página de inicio → redirige al dashboard general
Route::get('/', fn() => redirect()->route('dashboard.general'));

// Auth (Breeze)
require __DIR__.'/auth.php';

// Rutas Autenticadas
Route::middleware(['auth'])->group(function () {
    
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard General
    Route::get('/dashboard', [DashboardGeneralController::class, 'index'])->name('dashboard.general');

    // ─── Módulos con scope de PROYECTO ─────────────────────────────
    Route::prefix('proyecto/{proyecto:slug}')
         ->name('proyecto.')
         ->middleware([EnsureProyectoAccess::class])
         ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Proyecto\DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('lotes',          \App\Http\Controllers\Proyecto\LoteController::class);
        Route::resource('clientes',       \App\Http\Controllers\Proyecto\ClienteController::class);
        Route::resource('pagos',          \App\Http\Controllers\Proyecto\PagoController::class);
        Route::resource('ingresos',       \App\Http\Controllers\Proyecto\IngresoController::class);
        Route::resource('egresos',        \App\Http\Controllers\Proyecto\EgresoController::class);
        Route::resource('requerimientos', \App\Http\Controllers\Proyecto\RequerimientoController::class);

        Route::get('/cobranza',           [\App\Http\Controllers\Proyecto\CronogramaController::class, 'index'])->name('cobranza');
        Route::post('/cobranza/{cliente}/generar', [\App\Http\Controllers\Proyecto\CronogramaController::class, 'generar'])->name('cobranza.generar');
        Route::get('/pagos/{pago}/recibo', [\App\Http\Controllers\Proyecto\PagoController::class, 'recibo'])->name('pagos.recibo');
        Route::get('/flujo-caja',         [\App\Http\Controllers\Proyecto\FlujoCajaController::class, 'index'])->name('flujo-caja');
        Route::get('/flujo-caja/pdf',     [\App\Http\Controllers\Proyecto\FlujoCajaController::class, 'pdf'])->name('flujo-caja.pdf');
        Route::get('/documentos',         [\App\Http\Controllers\Proyecto\DocumentoController::class, 'index'])->name('documentos');
        Route::post('/documentos',        [\App\Http\Controllers\Proyecto\DocumentoController::class, 'store'])->name('documentos.store');

        Route::get('/clientes/exportar',  [\App\Http\Controllers\Proyecto\ClienteController::class, 'exportar'])->name('clientes.exportar');
        Route::get('/ingresos/exportar',  [\App\Http\Controllers\Proyecto\IngresoController::class, 'exportar'])->name('ingresos.exportar');
    });

    // ─── Módulos GLOBALES ───────────────────────────────────────────
    Route::get('/clientes-global',    [\App\Http\Controllers\Global\ClienteController::class, 'index'])->name('global.clientes');
    Route::resource('caja-general',   \App\Http\Controllers\Global\CajaGeneralController::class)->middleware('permission:ver-caja-general');
    Route::resource('proveedores',    \App\Http\Controllers\Global\ProveedorController::class)->middleware('permission:ver-proveedores');
    Route::resource('caja-chica',     \App\Http\Controllers\Global\PedidoCajaChicaController::class)->middleware('permission:ver-pedidos-caja-chica');
    Route::resource('asistencias',    \App\Http\Controllers\Global\AsistenciaController::class)->middleware('permission:ver-asistencias');
    Route::resource('inventario',     \App\Http\Controllers\Global\InventarioController::class)->middleware('permission:ver-inventario');
    Route::resource('leads',          \App\Http\Controllers\Global\LeadController::class)->middleware('permission:ver-leads');

    // ─── PANEL DE ADMINISTRACIÓN (solo dueño) ──────────────────────
    Route::prefix('admin')->name('admin.')->middleware('role:dueño')->group(function () {
        Route::resource('proyectos', \App\Http\Controllers\Admin\ProyectoController::class);
        Route::resource('users',     \App\Http\Controllers\Admin\UserController::class);
        Route::resource('permisos',  \App\Http\Controllers\Admin\PermisoController::class);
    });
});
