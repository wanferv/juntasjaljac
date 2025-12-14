<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CargosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $cargos = [
            // Mesa Directiva - Cargos Obligatorios
            [
                'nombre' => 'Presidente',
                'nivel_jerarquico' => 1,
                'es_obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Vicepresidente',
                'nivel_jerarquico' => 2,
                'es_obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Tesorero',
                'nivel_jerarquico' => 3,
                'es_obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Secretario',
                'nivel_jerarquico' => 4,
                'es_obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Fiscal',
                'nivel_jerarquico' => 5,
                'es_obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            
            // Vocales - No obligatorios pero comunes
            [
                'nombre' => 'Vocal 1',
                'nivel_jerarquico' => 6,
                'es_obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Vocal 2',
                'nivel_jerarquico' => 7,
                'es_obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Vocal 3',
                'nivel_jerarquico' => 8,
                'es_obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            
            // Cargos de Comisiones
            [
                'nombre' => 'Coordinador de Comisión',
                'nivel_jerarquico' => 9,
                'es_obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Miembro de Comisión',
                'nivel_jerarquico' => 10,
                'es_obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
        ];

        DB::table('gup_cargos')->insert($cargos);

        $this->command->info('✓ Cargos creados exitosamente');
    }
}
