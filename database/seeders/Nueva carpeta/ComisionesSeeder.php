<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ComisionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $comisiones = [
            [
                'nombre' => 'Comisión de Obras',
                'icono' => 'ti ti-hammer',
                'color' => '#206bc4',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Salud',
                'icono' => 'ti ti-medical-cross',
                'color' => '#d63939',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Educación',
                'icono' => 'ti ti-book',
                'color' => '#4299e1',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Deportes y Recreación',
                'icono' => 'ti ti-ball-basketball',
                'color' => '#f76707',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Cultura',
                'icono' => 'ti ti-palette',
                'color' => '#ae3ec9',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Medio Ambiente',
                'icono' => 'ti ti-leaf',
                'color' => '#2fb344',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Seguridad',
                'icono' => 'ti ti-shield-check',
                'color' => '#fab005',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'nombre' => 'Comisión de Asuntos Sociales',
                'icono' => 'ti ti-users',
                'color' => '#e64980',
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
        ];

        DB::table('gup_comisiones')->insert($comisiones);

        $this->command->info('✓ Comisiones creadas exitosamente');
    }
}
