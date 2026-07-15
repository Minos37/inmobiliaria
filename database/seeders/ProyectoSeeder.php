<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProyectoSeeder extends Seeder
{
    public function run(): void
    {
        Proyecto::create([
            'nombre' => 'Proyecto Residencial Beatriz',
            'slug' => Str::slug('Proyecto Residencial Beatriz'),
            'color' => '#3498db',
            'ubicacion' => 'Av. Central 123',
            'departamento' => 'Lima',
            'provincia' => 'Lima',
            'distrito' => 'Lurín',
            'descripcion' => 'Un hermoso proyecto residencial.',
        ]);

        Proyecto::create([
            'nombre' => 'Condominio Las Palmas',
            'slug' => Str::slug('Condominio Las Palmas'),
            'color' => '#2ecc71',
            'ubicacion' => 'Km 40 Panamericana Sur',
            'departamento' => 'Lima',
            'provincia' => 'Lima',
            'distrito' => 'Punta Hermosa',
            'descripcion' => 'Condominio exclusivo frente al mar.',
        ]);
    }
}
