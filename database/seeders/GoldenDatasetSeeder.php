<?php

namespace Database\Seeders;

use App\Models\Libro;
use App\Models\Movimiento;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GoldenDatasetSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios (3 actores)
        User::updateOrCreate(
            ['email' => 'bibliotecario@bibliohoy.test'],
            ['name' => 'Biblio Tecario', 'password' => Hash::make('password'), 'role' => 'bibliotecario']
        );
        User::updateOrCreate(
            ['email' => 'direccion@bibliohoy.test'],
            ['name' => 'Dirección', 'password' => Hash::make('password'), 'role' => 'direccion']
        );
        User::updateOrCreate(
            ['email' => 'estudiante@bibliohoy.test'],
            ['name' => 'Estudiante Demo', 'password' => Hash::make('password'), 'role' => 'estudiante']
        );

        // Dataset dorado (docs/dss/dataset-dorado.md)
        $l1 = Libro::updateOrCreate(
            ['titulo' => 'Base de Datos'],
            ['autor' => 'Autor BD', 'isbn' => 'ISBN-BD-001', 'minimo_disponible' => 3]
        );
        $l2 = Libro::updateOrCreate(
            ['titulo' => 'Programacion I'],
            ['autor' => 'Autor Prog', 'isbn' => 'ISBN-PROG-001', 'minimo_disponible' => 2]
        );
        $l3 = Libro::updateOrCreate(
            ['titulo' => 'Redes'],
            ['autor' => 'Autor Redes', 'isbn' => 'ISBN-RED-001', 'minimo_disponible' => null] // RN-05
        );

        // Movimientos (idempotente: solo si no hay movimientos aún)
        if (Movimiento::count() === 0) {
            Movimiento::create(['libro_id' => $l1->id, 'tipo' => 'INGRESO', 'cantidad' => 5, 'fecha' => '2026-12-10']);
            Movimiento::create(['libro_id' => $l1->id, 'tipo' => 'SALIDA',  'cantidad' => 3, 'fecha' => '2026-12-12']);

            Movimiento::create(['libro_id' => $l2->id, 'tipo' => 'INGRESO', 'cantidad' => 2, 'fecha' => '2026-12-10']);

            Movimiento::create(['libro_id' => $l3->id, 'tipo' => 'INGRESO', 'cantidad' => 4, 'fecha' => '2026-12-10']);
        }
    }
}
