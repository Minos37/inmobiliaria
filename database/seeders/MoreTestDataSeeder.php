<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MoreTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_PE');
        $asesor = \App\Models\User::where('rol', 'asesor')->first();
        if (!$asesor) return;

        // 1. Crear un proyecto 100% vendido
        $proyectoVendido = \App\Models\Proyecto::firstOrCreate(
            ['slug' => 'proyecto-oasis-vendido'],
            ['nombre' => 'Proyecto Oasis (100% Vendido)', 'color' => '#8b5cf6', 'distrito' => 'Pachacamac', 'ubicacion' => 'Av. Paul Poblet s/n', 'descripcion' => 'Proyecto exclusivo totalmente vendido.']
        );
        $asesor->proyectos()->syncWithoutDetaching([$proyectoVendido->id]);

        // Generar 10 Lotes y venderlos todos
        for ($i = 1; $i <= 10; $i++) {
            $lote = \App\Models\Lote::firstOrCreate(
                ['proyecto_id' => $proyectoVendido->id, 'manzana' => 'A', 'numero' => $i],
                ['metraje' => rand(120, 200), 'precio_inicial' => rand(25000, 45000), 'estado' => 'Vendido']
            );

            // Crear cliente que lo compró al contado
            $cliente = \App\Models\Cliente::create([
                'proyecto_id' => $proyectoVendido->id,
                'asesor_id' => $asesor->id,
                'lote_id' => $lote->id,
                'nombres' => $faker->firstName,
                'apellidos' => $faker->lastName . ' ' . $faker->lastName,
                'dni' => $faker->numerify('########'),
                'telefono' => $faker->numerify('9########'),
                'email' => $faker->email,
                'direccion' => $faker->address,
                'estado' => 'contado',
                'precio_lote' => $lote->precio_inicial,
                'cuota_mensual' => 0,
                'numero_cuotas' => 0,
                'fecha_registro' => now()->subMonths(rand(3, 8))->toDateString()
            ]);

            // Ingreso de la venta
            \App\Models\Ingreso::create([
                'proyecto_id' => $proyectoVendido->id,
                'cliente_id' => $cliente->id,
                'lote_id' => $lote->id,
                'concepto' => 'Pago total lote ' . $lote->numero,
                'monto' => $lote->precio_inicial,
                'fecha' => $cliente->fecha_registro
            ]);
        }

        // 2. Generar clientes atrasados (modificar cronogramas existentes y crear nuevos)
        // Agarrar todos los cronogramas pendientes y atrasar algunos
        $cronogramas = \App\Models\CronogramaPago::where('estado', 'pendiente')->inRandomOrder()->take(15)->get();
        
        foreach ($cronogramas as $idx => $cuota) {
            // Atrasar la cuota
            $cuota->update([
                'estado' => 'atrasado',
                'fecha_vencimiento' => now()->subDays(rand(5, 45))->toDateString()
            ]);
        }

        // Agregar un par de clientes nuevos específicamente para ser muy morosos (3 meses atrasados)
        $proyectoActivo = \App\Models\Proyecto::where('slug', '!=', 'proyecto-oasis-vendido')->first();
        if ($proyectoActivo) {
            $lotesLibres = $proyectoActivo->lotes()->where('estado', 'Libre')->take(2)->get();
            foreach ($lotesLibres as $lote) {
                $cliente = \App\Models\Cliente::create([
                    'proyecto_id' => $proyectoActivo->id,
                    'asesor_id' => $asesor->id,
                    'lote_id' => $lote->id,
                    'nombres' => $faker->firstName,
                    'apellidos' => $faker->lastName . ' (Moroso)',
                    'dni' => $faker->numerify('########'),
                    'telefono' => $faker->numerify('9########'),
                    'estado' => 'financiamiento',
                    'precio_lote' => $lote->precio_inicial,
                    'cuota_mensual' => 800,
                    'numero_cuotas' => 24,
                    'fecha_registro' => now()->subMonths(4)->toDateString()
                ]);

                $lote->update(['estado' => 'Financiamiento']);

                // Cuotas atrasadas (las primeras 3 cuotas)
                for ($c = 1; $c <= 3; $c++) {
                    \App\Models\CronogramaPago::create([
                        'proyecto_id' => $proyectoActivo->id,
                        'cliente_id' => $cliente->id,
                        'lote_id' => $lote->id,
                        'numero_cuota' => $c,
                        'monto' => 800,
                        'fecha_vencimiento' => now()->subMonths(4 - $c)->toDateString(),
                        'estado' => 'atrasado'
                    ]);
                }
                
                // Cuotas pendientes (el resto)
                for ($c = 4; $c <= 24; $c++) {
                    \App\Models\CronogramaPago::create([
                        'proyecto_id' => $proyectoActivo->id,
                        'cliente_id' => $cliente->id,
                        'lote_id' => $lote->id,
                        'numero_cuota' => $c,
                        'monto' => 800,
                        'fecha_vencimiento' => now()->addMonths($c - 3)->toDateString(),
                        'estado' => 'pendiente'
                    ]);
                }
            }
        }
    }
}
