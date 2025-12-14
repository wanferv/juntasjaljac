<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JuntasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tipos de Juntas
        DB::table('gj_ju_tipos_juntas')->insert([
            ['id' => 1, 'name' => 'JAL', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Jac', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Estados de Juntas
        DB::table('gj_ju_estado_juntas')->insert([
            ['id' => 1, 'name' => 'Activa', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Inactiva', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Localidades (basado en el dump)
        DB::table('gj_ju_localidades')->insert([
            ['id' => 1, 'name' => 'Localidad 1', 'id_ciudad' => 890, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Localidad 2', 'id_ciudad' => 890, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
