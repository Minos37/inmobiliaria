<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
            // Proyectos
            'ver-proyectos', 'crear-proyectos', 'editar-proyectos', 'eliminar-proyectos',
            // Lotes
            'ver-lotes', 'editar-lotes',
            // Clientes
            'ver-clientes', 'crear-clientes', 'editar-clientes', 'eliminar-clientes',
            // Pagos / Cobranza
            'ver-pagos', 'registrar-pagos', 'ver-cronograma',
            // Ingresos / Egresos
            'ver-ingresos', 'registrar-ingresos',
            'ver-egresos', 'registrar-egresos',
            // Caja General
            'ver-caja-general', 'registrar-caja-general',
            // RRHH
            'ver-colaboradores', 'gestionar-colaboradores',
            'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
            // Proveedores
            'ver-proveedores', 'gestionar-proveedores',
            // Asistencias
            'ver-asistencias', 'marcar-asistencia',
            // Inventario
            'ver-inventario', 'gestionar-inventario',
            // Leads
            'ver-leads', 'gestionar-leads',
            // Admin
            'gestionar-usuarios', 'gestionar-permisos',
        ];

        foreach ($permisos as $permiso) {
            Permission::create(['name' => $permiso]);
        }

        // Rol: dueño (todo)
        Role::create(['name' => 'dueño'])->givePermissionTo(Permission::all());

        // Rol: gerencia
        Role::create(['name' => 'gerencia'])->givePermissionTo([
            'ver-proyectos', 'ver-lotes', 'editar-lotes',
            'ver-clientes', 'crear-clientes', 'editar-clientes',
            'ver-pagos', 'registrar-pagos', 'ver-cronograma',
            'ver-ingresos', 'registrar-ingresos',
            'ver-egresos', 'registrar-egresos',
            'ver-caja-general', 'registrar-caja-general',
            'ver-colaboradores', 'gestionar-colaboradores',
            'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
            'ver-proveedores', 'ver-leads', 'gestionar-leads',
        ]);

        // Rol: asesor
        Role::create(['name' => 'asesor'])->givePermissionTo([
            'ver-lotes', 'ver-clientes', 'crear-clientes', 'editar-clientes',
            'ver-pagos', 'registrar-pagos', 'ver-cronograma',
            'ver-leads', 'gestionar-leads',
            'marcar-asistencia',
        ]);

        Role::create(['name' => 'administracion'])->givePermissionTo([
            'ver-proyectos', 'ver-lotes', 'ver-clientes', 'ver-pagos', 'ver-cronograma',
            'ver-ingresos', 'ver-egresos',
            'ver-caja-general', 'registrar-caja-general',
            'ver-colaboradores', 'gestionar-colaboradores',
            'ver-pedidos-caja-chica', 'aprobar-pedidos-caja-chica',
            'ver-proveedores', 'gestionar-proveedores',
        ]);

        Role::create(['name' => 'marketing'])->givePermissionTo([
            'ver-leads', 'gestionar-leads', 'ver-proyectos',
        ]);

        Role::create(['name' => 'almacen'])->givePermissionTo([
            'ver-inventario', 'gestionar-inventario',
        ]);
    }
}
