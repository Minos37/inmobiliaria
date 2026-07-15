<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('es_PE');

        $asesor = \App\Models\User::where('rol', 'asesor')->first();
        if (!$asesor) return;

        // Crear 2 proyectos más de prueba
        $proyectosData = [
            ['nombre' => 'Residencial Los Sauces', 'slug' => 'residencial-los-sauces', 'color' => '#10b981', 'distrito' => 'Comas', 'ubicacion' => 'Av. Retablo 123', 'descripcion' => 'Lotes de 120m2 con parques.'],
            ['nombre' => 'Condominio El Sol', 'slug' => 'condominio-el-sol', 'color' => '#f59e0b', 'distrito' => 'Carabayllo', 'ubicacion' => 'Av. Camino Real 456', 'descripcion' => 'Condominio cerrado de 90m2.'],
        ];

        $proyectos = [];
        foreach ($proyectosData as $pData) {
            $proyecto = \App\Models\Proyecto::firstOrCreate(['slug' => $pData['slug']], $pData);
            $asesor->proyectos()->syncWithoutDetaching([$proyecto->id]);
            $proyectos[] = $proyecto;
        }

        // Agregar al primer proyecto también
        $proyectos[] = \App\Models\Proyecto::first();

        foreach ($proyectos as $proyecto) {
            // Generar 20 Lotes por proyecto
            for ($i = 1; $i <= 20; $i++) {
                $manzana = chr(65 + rand(0, 3)); // A, B, C, D
                \App\Models\Lote::firstOrCreate(
                    ['proyecto_id' => $proyecto->id, 'manzana' => $manzana, 'numero' => $i],
                    [
                        'metraje' => rand(90, 150),
                        'precio_inicial' => rand(15000, 30000),
                        'estado' => 'Libre'
                    ]
                );
            }

            // Generar 5 clientes por proyecto
            $lotesLibres = $proyecto->lotes()->where('estado', 'Libre')->take(5)->get();
            foreach ($lotesLibres as $lote) {
                $estadoVenta = $faker->randomElement(['financiamiento', 'contado']);
                $cliente = \App\Models\Cliente::create([
                    'proyecto_id' => $proyecto->id,
                    'asesor_id' => $asesor->id,
                    'lote_id' => $lote->id,
                    'nombres' => $faker->firstName,
                    'apellidos' => $faker->lastName . ' ' . $faker->lastName,
                    'dni' => $faker->numerify('########'),
                    'telefono' => $faker->numerify('9########'),
                    'email' => $faker->email,
                    'direccion' => $faker->address,
                    'estado' => $estadoVenta,
                    'precio_lote' => $lote->precio_inicial,
                    'cuota_mensual' => $estadoVenta == 'financiamiento' ? rand(500, 1000) : 0,
                    'numero_cuotas' => $estadoVenta == 'financiamiento' ? rand(12, 36) : 0,
                    'fecha_registro' => now()->subDays(rand(1, 60))->toDateString()
                ]);

                $lote->update(['estado' => $estadoVenta == 'contado' ? 'Vendido' : 'Financiamiento']);

                // Generar ingresos (cuota inicial o pago al contado)
                $montoInicial = $estadoVenta == 'contado' ? $lote->precio_inicial : rand(1000, 5000);
                \App\Models\Ingreso::create([
                    'proyecto_id' => $proyecto->id,
                    'cliente_id' => $cliente->id,
                    'lote_id' => $lote->id,
                    'concepto' => $estadoVenta == 'contado' ? 'Pago al contado lote ' . $lote->numero : 'Cuota inicial lote ' . $lote->numero,
                    'monto' => $montoInicial,
                    'fecha' => now()->subDays(rand(1, 30))->toDateString()
                ]);

                // Si es financiamiento, crear cronograma
                if ($estadoVenta == 'financiamiento') {
                    for ($c = 1; $c <= $cliente->numero_cuotas; $c++) {
                        \App\Models\CronogramaPago::create([
                            'proyecto_id' => $proyecto->id,
                            'cliente_id' => $cliente->id,
                            'lote_id' => $lote->id,
                            'numero_cuota' => $c,
                            'monto' => $cliente->cuota_mensual,
                            'fecha_vencimiento' => now()->addMonths($c)->toDateString(),
                            'estado' => 'pendiente'
                        ]);
                    }
                }
            }

            // Generar algunos egresos por proyecto
            for ($e = 0; $e < 3; $e++) {
                \App\Models\Egreso::create([
                    'proyecto_id' => $proyecto->id,
                    'descripcion' => $faker->randomElement(['Movilidad asesor', 'Materiales de oficina', 'Publicidad en FB', 'Trámites notariales']),
                    'monto' => rand(50, 500),
                    'fecha' => now()->subDays(rand(1, 30))->toDateString(),
                    'categoria' => 'Administrativo'
                ]);
            }
        }
    }
}
