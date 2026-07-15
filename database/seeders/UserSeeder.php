<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Proyecto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Dueño
        $dueno = User::create([
            'name' => 'Admin Dueño',
            'usuario' => 'admin',
            'email' => 'admin@inmobiliariabeatriz.com',
            'password' => Hash::make('password'),
            'rol' => 'dueño',
        ]);
        $dueno->assignRole('dueño');

        // Gerencia
        $gerente = User::create([
            'name' => 'Carlos Gerente',
            'usuario' => 'carlosg',
            'email' => 'gerencia@inmobiliariabeatriz.com',
            'password' => Hash::make('password'),
            'rol' => 'gerencia',
        ]);
        $gerente->assignRole('gerencia');

        // Asesor
        $asesor = User::create([
            'name' => 'Ana Asesora',
            'usuario' => 'anaa',
            'email' => 'ana@inmobiliariabeatriz.com',
            'password' => Hash::make('password'),
            'rol' => 'asesor',
        ]);
        $asesor->assignRole('asesor');

        // Asignar los proyectos creados al asesor (el dueño no necesita, pero por consistencia)
        $proyectos = Proyecto::all();
        $asesor->proyectos()->attach($proyectos->pluck('id'));
        $gerente->proyectos()->attach($proyectos->pluck('id'));
    }
}
